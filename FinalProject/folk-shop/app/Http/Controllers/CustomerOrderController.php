<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Review;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class CustomerOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status', 'all');
        $userId = Auth::id();

        $query = Order::with(['store', 'items', 'payment'])
            ->where('user_id', $userId)
            ->latest();

        if ($status !== 'all' && array_key_exists($status, Order::statusOptions())) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(10)->withQueryString();

        $counts = [
            'all' => Order::where('user_id', $userId)->count(),
            Order::STATUS_PENDING_PAYMENT => Order::where('user_id', $userId)->where('status', Order::STATUS_PENDING_PAYMENT)->count(),
            Order::STATUS_PROCESSING => Order::where('user_id', $userId)->where('status', Order::STATUS_PROCESSING)->count(),
            Order::STATUS_SHIPPED => Order::where('user_id', $userId)->where('status', Order::STATUS_SHIPPED)->count(),
            Order::STATUS_COMPLETED => Order::where('user_id', $userId)->where('status', Order::STATUS_COMPLETED)->count(),
            Order::STATUS_CANCELLED => Order::where('user_id', $userId)->where('status', Order::STATUS_CANCELLED)->count(),
        ];

        return view('customer.orders.index', compact('orders', 'status', 'counts'));
    }

    public function show(string $orderCode): View
    {
        $order = Order::with(['store', 'items.product', 'payment', 'voucher', 'reviews'])
            ->where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $reviewedProductIds = $order->reviews
            ->where('user_id', Auth::id())
            ->pluck('product_id')
            ->all();

        return view('customer.orders.show', compact('order', 'reviewedProductIds'));
    }

    public function payment(string $orderCode): View|RedirectResponse
    {
        $order = Order::with(['store', 'items', 'payment'])
            ->where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status === Order::STATUS_CANCELLED) {
            return redirect()->route('orders.show', $order->order_code)
                ->with('error', 'Pesanan ini telah dibatalkan.');
        }

        return view('customer.orders.payment', compact('order'));
    }

    public function uploadProof(Request $request, string $orderCode): RedirectResponse
    {
        $order = Order::with('payment')
            ->where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status !== Order::STATUS_PENDING_PAYMENT) {
            return redirect()->route('orders.show', $order->order_code)
                ->with('error', 'Pesanan ini tidak lagi menunggu pembayaran.');
        }

        $request->validate([
            'proof_image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:200'],
        ], [
            'proof_image.required' => 'Silakan unggah foto/screenshot bukti transfer.',
            'proof_image.mimes' => 'Format file bukti pembayaran harus JPG, PNG, atau WEBP.',
            'proof_image.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $file = $request->file('proof_image');
        $filename = 'proof-' . Str::lower($order->order_code) . '-' . time() . '.' . $file->getClientOriginalExtension();
        $destination = public_path('uploads/payments');
        if (! is_dir($destination)) {
            mkdir($destination, 0775, true);
        }
        $file->move($destination, $filename);

        $order->payment->update([
            'proof_image' => 'uploads/payments/' . $filename,
            'status' => Payment::STATUS_WAITING,
            'notes' => $request->input('notes') ?: 'Bukti pembayaran diunggah pembeli, menunggu verifikasi Admin.',
        ]);

        return redirect()->route('orders.show', $order->order_code)
            ->with('success', 'Bukti pembayaran berhasil diunggah! Admin akan segera memverifikasi pembayaran Anda.');
    }

    public function simulatePay(string $orderCode, OrderService $orderService): RedirectResponse
    {
        $order = Order::with('payment')
            ->where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status !== Order::STATUS_PENDING_PAYMENT) {
            return redirect()->route('orders.show', $order->order_code)
                ->with('error', 'Pesanan ini tidak dalam status menunggu pembayaran.');
        }

        try {
            $orderService->markOrderPaid(
                $order,
                null,
                'Pembayaran instan terkonfirmasi otomatis (Sandbox Gateway FolkShop).'
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order->order_code)
            ->with('success', 'Pembayaran berhasil dikonfirmasi! Pesanan Anda kini sedang diproses oleh penjual.');
    }

    public function confirmReceived(string $orderCode, OrderService $orderService): RedirectResponse
    {
        $order = Order::where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        try {
            $orderService->completeOrder($order);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order->order_code)
            ->with('success', 'Terima kasih! Pesanan telah selesai. Anda kini dapat memberikan ulasan produk.');
    }

    public function cancel(Request $request, string $orderCode, OrderService $orderService): RedirectResponse
    {
        $order = Order::where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status !== Order::STATUS_PENDING_PAYMENT) {
            return back()->with('error', 'Pesanan yang sudah diproses/dikirim tidak dapat dibatalkan langsung oleh pembeli.');
        }

        $reason = trim((string) $request->input('cancel_reason', 'Dibatalkan oleh pembeli.'));

        try {
            $orderService->cancelOrder($order, $reason ?: 'Dibatalkan oleh pembeli.');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order->order_code)
            ->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
    }

    public function invoice(string $orderCode): View
    {
        $user = Auth::user();
        $order = Order::with(['user', 'store', 'items', 'payment', 'voucher'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        $allowed = $user->isAdmin()
            || $order->user_id === $user->id
            || ($user->isSeller() && $user->store && $order->store_id === $user->store->id);

        abort_unless($allowed, 403);

        return view('customer.orders.invoice', compact('order'));
    }

    public function storeReview(Request $request, string $orderCode): RedirectResponse
    {
        $order = Order::with('items')
            ->where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->where('status', Order::STATUS_COMPLETED)
            ->firstOrFail();

        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:600'],
        ], [
            'rating.required' => 'Pilih bintang penilaian (1–5).',
            'comment.required' => 'Tuliskan ulasan singkat mengenai produk ini.',
            'comment.min' => 'Ulasan minimal 5 karakter.',
        ]);

        $containsProduct = $order->items->contains('product_id', (int) $validated['product_id']);
        abort_unless($containsProduct, 403);

        Review::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $validated['product_id'],
                'order_id' => $order->id,
            ],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
            ]
        );

        return redirect()->route('orders.show', $order->order_code)
            ->with('success', 'Terima kasih! Ulasan produk Anda berhasil disimpan.');
    }
}
