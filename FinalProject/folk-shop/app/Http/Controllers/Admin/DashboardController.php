<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $validStatuses = [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_COMPLETED];

        $totalGmv = (float) Order::whereIn('status', $validStatuses)->sum('total_amount');
        $totalOrders = Order::count();
        $activeProducts = Product::where('is_active', true)->count();
        $activeStores = Store::where('status', 'active')->count();
        $totalUsers = User::count();
        $pendingPayments = Payment::with(['order.user', 'order.store'])
            ->where('status', Payment::STATUS_WAITING)
            ->latest()
            ->take(5)
            ->get();

        // Last 7 days platform revenue & orders chart
        $chartLabels = [];
        $chartRevenues = [];
        $chartOrders = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $dayOrders = Order::whereDate('created_at', $date->toDateString())
                ->whereIn('status', $validStatuses)
                ->get();
            $chartRevenues[] = (float) $dayOrders->sum('total_amount');
            $chartOrders[] = $dayOrders->count();
        }

        // Products per category chart
        $categoryStats = Category::withCount('products')
            ->orderByDesc('products_count')
            ->get();

        $recentOrders = Order::with(['user', 'store', 'payment'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalGmv',
            'totalOrders',
            'activeProducts',
            'activeStores',
            'totalUsers',
            'pendingPayments',
            'chartLabels',
            'chartRevenues',
            'chartOrders',
            'categoryStats',
            'recentOrders'
        ));
    }
}
