<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'store', 'payment'])->latest();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($storeId = $request->input('store_id')) {
            $query->where('store_id', $storeId);
        }

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where(fn ($q) => $q->where('order_code', 'like', "%{$search}%")->orWhere('shipping_recipient', 'like', "%{$search}%"));
        }

        $orders = $query->paginate(12)->withQueryString();
        $stores = Store::orderBy('name')->get();

        return view('admin.orders.index', compact('orders', 'stores'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'store', 'items', 'payment.verifier', 'voucher']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order, OrderService $orderService): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:processing,shipped,completed,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:80'],
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            match ($validated['status']) {
                Order::STATUS_PROCESSING => $orderService->markOrderPaid($order, $request->user(), 'Dikonfirmasi oleh Administrator.'),
                Order::STATUS_SHIPPED => $order->update([
                    'status' => Order::STATUS_SHIPPED,
                    'tracking_number' => ! empty($validated['tracking_number']) ? $validated['tracking_number'] : $order->tracking_number,
                    'shipped_at' => $order->shipped_at ?? now(),
                ]),
                Order::STATUS_COMPLETED => $orderService->completeOrder($order),
                Order::STATUS_CANCELLED => $orderService->cancelOrder($order, ! empty($validated['cancel_reason']) ? $validated['cancel_reason'] : 'Dibatalkan oleh Administrator.'),
            };
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', "Status pesanan {$order->order_code} berhasil diperbarui.");
    }
}
