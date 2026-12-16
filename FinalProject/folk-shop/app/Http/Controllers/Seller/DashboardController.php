<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $store = Auth::user()->store;
        abort_unless($store, 403, 'Akun penjual Anda belum memiliki toko.');

        $validStatuses = [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_COMPLETED];

        $totalRevenue = (float) Order::where('store_id', $store->id)
            ->whereIn('status', $validStatuses)
            ->sum('total_amount');

        $pendingProcessCount = Order::where('store_id', $store->id)
            ->where('status', Order::STATUS_PROCESSING)
            ->count();

        $activeProductsCount = $store->products()->where('is_active', true)->count();
        $totalOrdersCount = Order::where('store_id', $store->id)->count();
        $storeRating = round((float) ($store->reviews()->avg('rating') ?? 0), 1);

        // Last 7 days revenue chart
        $chartLabels = [];
        $chartRevenues = [];
        $chartOrderCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $dayOrders = Order::where('store_id', $store->id)
                ->whereDate('created_at', $date->toDateString())
                ->whereIn('status', $validStatuses)
                ->get();
            $chartRevenues[] = (float) $dayOrders->sum('total_amount');
            $chartOrderCounts[] = $dayOrders->count();
        }

        // Order status distribution
        $statusBreakdown = [];
        foreach (Order::statusOptions() as $key => $label) {
            $statusBreakdown[$label] = Order::where('store_id', $store->id)->where('status', $key)->count();
        }

        $recentOrders = Order::with(['user', 'payment'])
            ->where('store_id', $store->id)
            ->latest()
            ->take(6)
            ->get();

        $lowStockProducts = $store->products()
            ->where('is_active', true)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();

        return view('seller.dashboard', compact(
            'store',
            'totalRevenue',
            'pendingProcessCount',
            'activeProductsCount',
            'totalOrdersCount',
            'storeRating',
            'chartLabels',
            'chartRevenues',
            'chartOrderCounts',
            'statusBreakdown',
            'recentOrders',
            'lowStockProducts'
        ));
    }
}
