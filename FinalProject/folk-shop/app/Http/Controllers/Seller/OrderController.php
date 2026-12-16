<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $store = Auth::user()->store;
        abort_unless($store, 403);

        $query = Order::with(['user', 'items', 'payment'])
            ->where('store_id', $store->id)
            ->latest();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('shipping_recipient', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(12)->withQueryString();

        return view('seller.orders.index', compact('orders', 'store'));
    }

    public function show(Order $order): View
    {
        $store = Auth::user()->store;
        abort_unless($store && $order->store_id === $store->id, 403);

        $order->load(['user', 'items', 'payment', 'voucher']);

        return view('seller.orders.show', compact('order', 'store'));
    }

    public function updateStatus(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $store = Auth::user()->store;
        abort_unless($store && $order->store_id === $store->id, 403);

        $validated = $request->validate([
            'action' => ['required', 'in:ship,complete,cancel'],
            'tracking_number' => ['required_if:action,ship', 'nullable', 'string', 'min:5', 'max:80'],
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ], [
            'tracking_number.required_if' => 'Nomor resi pengiriman wajib diisi saat mengirim pesanan.',
        ]);

        try {
            if ($validated['action'] === 'ship') {
                if ($order->status !== Order::STATUS_PROCESSING) {
                    throw new RuntimeException('Hanya pesanan berstatus Diproses yang dapat dikirim.');
                }
                $order->update([
                    'status' => Order::STATUS_SHIPPED,
                    'tracking_number' => strtoupper(trim($validated['tracking_number'])),
                    'shipped_at' => now(),
                ]);
                $msg = "Pesanan {$order->order_code} ditandai Dalam Pengiriman (Resi: {$order->tracking_number}).";
            } elseif ($validated['action'] === 'complete') {
                $orderService->completeOrder($order);
                $msg = "Pesanan {$order->order_code} ditandai Selesai.";
            } else {
                $orderService->cancelOrder($order, ! empty($validated['cancel_reason']) ? $validated['cancel_reason'] : 'Dibatalkan oleh penjual.');
                $msg = "Pesanan {$order->order_code} dibatalkan dan stok produk telah dikembalikan.";
            }
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('seller.orders.show', $order)->with('success', $msg);
    }
}
