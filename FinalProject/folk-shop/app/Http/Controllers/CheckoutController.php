<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ShippingAddress;
use App\Models\Voucher;
use App\Services\OrderService;
use App\Support\Format;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        $cartItems = CartItem::with(['product.store', 'product.category'])
            ->where('user_id', $user->id)
            ->where('is_selected', true)
            ->get()
            ->filter(fn ($i) => $i->product && $i->product->is_active && $i->product->stock > 0);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Pilih minimal satu produk yang tersedia di keranjang untuk melanjutkan checkout.');
        }

        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                return redirect()->route('cart.index')
                    ->with('error', "Stok \"{$item->product->name}\" hanya tersisa {$item->product->stock}. Mohon sesuaikan jumlah di keranjang.");
            }
        }

        $groupedByStore = $cartItems->groupBy(fn ($i) => $i->product->store_id);
        $grandSubtotal = (float) $cartItems->sum(fn ($i) => (float) $i->product->price * $i->quantity);
        $defaultShippingTotal = $groupedByStore->count() * Order::SHIPPING_OPTIONS['reguler']['cost'];

        $addresses = $user->shippingAddresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        $activeVouchers = Voucher::where('is_active', true)
            ->whereColumn('used_count', '<', 'quota')
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->orderBy('min_purchase')
            ->get();

        $shippingOptions = Order::SHIPPING_OPTIONS;
        $paymentMethods = Payment::methodOptions();

        return view('customer.checkout', compact(
            'cartItems',
            'groupedByStore',
            'grandSubtotal',
            'defaultShippingTotal',
            'addresses',
            'activeVouchers',
            'shippingOptions',
            'paymentMethods'
        ));
    }

    public function validateVoucher(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->input('code', '')));
        $subtotal = (float) $request->input('subtotal', 0);

        if ($code === '') {
            return response()->json(['valid' => false, 'message' => 'Masukkan kode voucher terlebih dahulu.', 'discount' => 0]);
        }

        $voucher = Voucher::where('code', $code)->first();
        if (! $voucher) {
            return response()->json(['valid' => false, 'message' => 'Kode voucher tidak ditemukan.', 'discount' => 0]);
        }

        $result = $voucher->evaluateFor($subtotal);

        return response()->json([
            'valid' => $result['valid'],
            'message' => $result['message'],
            'discount' => $result['discount'],
            'discount_formatted' => Format::rupiah($result['discount']),
            'code' => $voucher->code,
            'name' => $voucher->name,
        ]);
    }

    public function process(Request $request, OrderService $orderService): RedirectResponse
    {
        $user = Auth::user();
        $useNewAddress = $request->input('address_mode') === 'new' || $user->shippingAddresses()->count() === 0;

        $rules = [
            'payment_method' => ['required', 'in:bank_transfer,qris,ewallet,cod'],
            'shipping_methods' => ['required', 'array'],
            'shipping_methods.*' => ['required', 'in:hemat,reguler,express'],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'string', 'max:250'],
            'voucher_code' => ['nullable', 'string', 'max:40'],
        ];

        if ($useNewAddress) {
            $rules = array_merge($rules, [
                'label' => ['required', 'string', 'max:50'],
                'recipient_name' => ['required', 'string', 'min:3', 'max:120'],
                'phone' => ['required', 'string', 'min:9', 'max:25'],
                'address_line' => ['required', 'string', 'min:8', 'max:400'],
                'city' => ['required', 'string', 'max:80'],
                'province' => ['required', 'string', 'max:80'],
                'postal_code' => ['required', 'string', 'max:15'],
            ]);
        } else {
            $rules['shipping_address_id'] = ['required', 'integer'];
        }

        $validated = $request->validate($rules, [
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'address_line.required' => 'Alamat lengkap pengiriman wajib diisi.',
        ]);

        if ($useNewAddress) {
            $isFirst = $user->shippingAddresses()->count() === 0;
            $address = ShippingAddress::create([
                'user_id' => $user->id,
                'label' => $validated['label'],
                'recipient_name' => $validated['recipient_name'],
                'phone' => $validated['phone'],
                'address_line' => $validated['address_line'],
                'city' => $validated['city'],
                'province' => $validated['province'],
                'postal_code' => $validated['postal_code'],
                'is_default' => $isFirst,
            ]);
        } else {
            $address = ShippingAddress::where('user_id', $user->id)
                ->findOrFail($validated['shipping_address_id']);
        }

        try {
            $orders = $orderService->checkout(
                user: $user,
                address: $address,
                shippingMethodsByStore: $validated['shipping_methods'],
                notesByStore: $validated['notes'] ?? [],
                paymentMethod: $validated['payment_method'],
                voucherCode: $validated['voucher_code'] ?? null
            );
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        if ($orders->count() === 1) {
            $order = $orders->first();
            if ($order->status === Order::STATUS_PENDING_PAYMENT) {
                return redirect()->route('orders.payment', $order->order_code)
                    ->with('success', "Pesanan {$order->order_code} berhasil dibuat! Silakan selesaikan pembayaran.");
            }

            return redirect()->route('orders.show', $order->order_code)
                ->with('success', "Pesanan COD {$order->order_code} berhasil dibuat dan sedang diproses penjual.");
        }

        return redirect()->route('orders.index')
            ->with('success', "{$orders->count()} pesanan dari beberapa toko berhasil dibuat! Silakan cek status & pembayaran masing-masing pesanan.");
    }
}
