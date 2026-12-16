<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\Voucher;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->get();

        $flashSaleProducts = Product::active()
            ->flashSale()
            ->where('stock', '>', 0)
            ->with(['store', 'category'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByDesc('sold_count')
            ->take(6)
            ->get();

        $featuredStores = Store::active()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->withAvg('reviews', 'rating')
            ->orderByDesc('is_verified')
            ->orderByDesc('products_count')
            ->take(3)
            ->get();

        $recommendedProducts = Product::active()
            ->with(['store', 'category'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByDesc('sold_count')
            ->orderByDesc('created_at')
            ->take(12)
            ->get();

        $activeVouchers = Voucher::where('is_active', true)
            ->whereColumn('used_count', '<', 'quota')
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->orderBy('min_purchase')
            ->take(3)
            ->get();

        return view('storefront.home', compact(
            'categories',
            'flashSaleProducts',
            'featuredStores',
            'recommendedProducts',
            'activeVouchers'
        ));
    }
}
