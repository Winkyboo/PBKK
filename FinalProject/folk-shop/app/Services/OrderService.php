<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ShippingAddress;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    /**
     * Create one or more orders (split per store like Shopee) inside an atomic DB transaction.
     *
     * @param  array<int, string>  $shippingMethodsByStore  [store_id => 'hemat'|'reguler'|'express']
     * @param  array<int, string|null>  $notesByStore  [store_id => 'catatan']
     * @return Collection<int, Order>
     */
    public function checkout(
        User $user,
        ShippingAddress $address,
        array $shippingMethodsByStore,
        array $notesByStore,
        string $paymentMethod,
        ?string $voucherCode = null
    ): Collection {
        return DB::transaction(function () use (
            $user,
            $address,
            $shippingMethodsByStore,
            $notesByStore,
            $paymentMethod,
            $voucherCode
        ) {
            $cartItems = CartItem::with(['product.store'])
                ->where('user_id', $user->id)
                ->where('is_selected', true)
                ->get();

            if ($cartItems->isEmpty()) {
                throw new RuntimeException('Tidak ada produk terpilih di keranjang belanja Anda.');
            }

            // Lock all products to prevent overselling
            $productIds = $cartItems->pluck('product_id')->unique()->values();
            $lockedProducts = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $groupedByStore = collect();
            $grandSubtotal = 0.0;

            foreach ($cartItems as $cartItem) {
                $product = $lockedProducts->get($cartItem->product_id);
                if (! $product || ! $product->is_active || ! $product->store || $product->store->status !== 'active') {
                    throw new RuntimeException('Salah satu produk di keranjang sudah tidak tersedia.');
                }

                if ($product->store->user_id === $user->id) {
                    throw new RuntimeException("Anda tidak dapat membeli produk dari toko Anda sendiri ({$product->name}).");
                }

                if ($product->stock < $cartItem->quantity) {
                    throw new RuntimeException("Stok produk \"{$product->name}\" tidak mencukupi (tersisa {$product->stock}).");
                }

                $lineSubtotal = (float) $product->price * $cartItem->quantity;
                $grandSubtotal += $lineSubtotal;

                $storeId = $product->store_id;
                if (! $groupedByStore->has($storeId)) {
                    $groupedByStore->put($storeId, collect());
                }
                $groupedByStore->get($storeId)->push([
                    'cart_item' => $cartItem,
                    'product' => $product,
                    'subtotal' => $lineSubtotal,
                ]);
            }

            // Evaluate & lock voucher if provided
            $voucher = null;
            $totalDiscount = 0.0;
            if ($voucherCode && trim($voucherCode) !== '') {
                $voucher = Voucher::where('code', strtoupper(trim($voucherCode)))
                    ->lockForUpdate()
                    ->first();

                if (! $voucher) {
                    throw new RuntimeException('Kode voucher tidak ditemukan.');
                }

                $evaluation = $voucher->evaluateFor($grandSubtotal);
                if (! $evaluation['valid']) {
                    throw new RuntimeException($evaluation['message']);
                }

                $totalDiscount = $evaluation['discount'];
            }

            $checkoutBatch = 'BCH-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));
            $createdOrders = collect();
            $remainingDiscount = $totalDiscount;
            $storeCount = $groupedByStore->count();
            $storeIndex = 0;

            foreach ($groupedByStore as $storeId => $entries) {
                $storeIndex++;
                $storeSubtotal = (float) $entries->sum('subtotal');

                $shippingKey = $shippingMethodsByStore[$storeId] ?? 'reguler';
                $shippingOption = Order::SHIPPING_OPTIONS[$shippingKey] ?? Order::SHIPPING_OPTIONS['reguler'];
                $shippingCost = (float) $shippingOption['cost'];

                // Proportional voucher discount split across stores
                if ($totalDiscount > 0) {
                    if ($storeIndex === $storeCount) {
                        $storeDiscount = min($remainingDiscount, $storeSubtotal);
                    } else {
                        $storeDiscount = round(($storeSubtotal / max($grandSubtotal, 1)) * $totalDiscount, 2);
                        $storeDiscount = min($storeDiscount, $storeSubtotal, $remainingDiscount);
                    }
                    $remainingDiscount = max(0, round($remainingDiscount - $storeDiscount, 2));
                } else {
                    $storeDiscount = 0.0;
                }

                $totalAmount = max(0, $storeSubtotal + $shippingCost - $storeDiscount);

                $isCod = $paymentMethod === Payment::METHOD_COD;
                $orderCode = $this->generateUniqueOrderCode();

                $order = Order::create([
                    'order_code' => $orderCode,
                    'checkout_batch' => $checkoutBatch,
                    'user_id' => $user->id,
                    'store_id' => $storeId,
                    'voucher_id' => $voucher?->id,
                    'shipping_recipient' => $address->recipient_name,
                    'shipping_phone' => $address->phone,
                    'shipping_address' => $address->address_line,
                    'shipping_city' => $address->city,
                    'shipping_province' => $address->province,
                    'shipping_postal_code' => $address->postal_code,
                    'shipping_method' => $shippingOption['label'],
                    'shipping_cost' => $shippingCost,
                    'subtotal' => $storeSubtotal,
                    'discount_amount' => $storeDiscount,
                    'total_amount' => $totalAmount,
                    'status' => $isCod ? Order::STATUS_PROCESSING : Order::STATUS_PENDING_PAYMENT,
                    'customer_note' => $notesByStore[$storeId] ?? null,
                ]);

                foreach ($entries as $entry) {
                    /** @var Product $product */
                    $product = $entry['product'];
                    /** @var CartItem $cartItem */
                    $cartItem = $entry['cart_item'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_price' => $product->price,
                        'product_image' => $product->image,
                        'quantity' => $cartItem->quantity,
                        'subtotal' => $entry['subtotal'],
                    ]);

                    $product->decrement('stock', $cartItem->quantity);
                }

                Payment::create([
                    'order_id' => $order->id,
                    'payment_code' => $this->generateUniquePaymentCode(),
                    'method' => $paymentMethod,
                    'amount' => $totalAmount,
                    'status' => Payment::STATUS_UNPAID,
                    'notes' => $isCod ? 'Pembayaran tunai saat pesanan diterima (COD).' : null,
                ]);

                $createdOrders->push($order->load(['items', 'store', 'payment']));
            }

            if ($voucher) {
                $voucher->increment('used_count');
            }

            CartItem::whereIn('id', $cartItems->pluck('id'))->delete();

            return $createdOrders;
        });
    }

    /**
     * Cancel an order and atomically restore reserved stock.
     */
    public function cancelOrder(Order $order, string $reason): Order
    {
        return DB::transaction(function () use ($order, $reason) {
            $order = Order::with(['items', 'payment'])->lockForUpdate()->findOrFail($order->id);

            if (! in_array($order->status, [Order::STATUS_PENDING_PAYMENT, Order::STATUS_PROCESSING], true)) {
                throw new RuntimeException('Pesanan dengan status saat ini tidak dapat dibatalkan.');
            }

            foreach ($order->items as $item) {
                $product = Product::withTrashed()->lockForUpdate()->find($item->product_id);
                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $order->update([
                'status' => Order::STATUS_CANCELLED,
                'cancelled_at' => now(),
                'cancel_reason' => $reason,
            ]);

            if ($order->payment && $order->payment->status === Payment::STATUS_PAID) {
                $order->payment->update([
                    'status' => Payment::STATUS_REFUNDED,
                    'notes' => 'Dana dikembalikan karena pesanan dibatalkan.',
                ]);
            }

            return $order->fresh(['items', 'payment', 'store']);
        });
    }

    /**
     * Mark payment as paid and move order to processing.
     */
    public function markOrderPaid(Order $order, ?User $verifier = null, ?string $notes = null): Order
    {
        return DB::transaction(function () use ($order, $verifier, $notes) {
            $order = Order::with('payment')->lockForUpdate()->findOrFail($order->id);

            if ($order->status === Order::STATUS_CANCELLED) {
                throw new RuntimeException('Pesanan yang sudah dibatalkan tidak dapat dibayar.');
            }

            if ($order->payment) {
                $order->payment->update([
                    'status' => Payment::STATUS_PAID,
                    'verified_by' => $verifier?->id,
                    'verified_at' => now(),
                    'notes' => $notes ?? $order->payment->notes,
                ]);
            }

            if ($order->status === Order::STATUS_PENDING_PAYMENT) {
                $order->update([
                    'status' => Order::STATUS_PROCESSING,
                    'paid_at' => now(),
                ]);
            } elseif (! $order->paid_at) {
                $order->update(['paid_at' => now()]);
            }

            return $order->fresh(['items', 'payment', 'store']);
        });
    }

    /**
     * Complete an order and increment product sold counts.
     */
    public function completeOrder(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $order = Order::with(['items', 'payment'])->lockForUpdate()->findOrFail($order->id);

            if ($order->status === Order::STATUS_COMPLETED) {
                return $order;
            }

            if (! in_array($order->status, [Order::STATUS_SHIPPED, Order::STATUS_PROCESSING], true)) {
                throw new RuntimeException('Pesanan hanya dapat diselesaikan setelah dikirim.');
            }

            foreach ($order->items as $item) {
                Product::withTrashed()
                    ->where('id', $item->product_id)
                    ->increment('sold_count', $item->quantity);
            }

            // If COD, mark payment as paid upon completion
            if ($order->payment && $order->payment->method === Payment::METHOD_COD && $order->payment->status !== Payment::STATUS_PAID) {
                $order->payment->update([
                    'status' => Payment::STATUS_PAID,
                    'verified_at' => now(),
                    'notes' => 'Dibayar tunai ke kurir (COD selesai).',
                ]);
            }

            $order->update([
                'status' => Order::STATUS_COMPLETED,
                'paid_at' => $order->paid_at ?? now(),
                'completed_at' => now(),
            ]);

            return $order->fresh(['items', 'payment', 'store']);
        });
    }

    private function generateUniqueOrderCode(): string
    {
        do {
            $code = 'FS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }

    private function generateUniquePaymentCode(): string
    {
        do {
            $code = 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Payment::where('payment_code', $code)->exists());

        return $code;
    }
}
