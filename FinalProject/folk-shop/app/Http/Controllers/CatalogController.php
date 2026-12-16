<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::active()
            ->with(['store', 'category'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                    ->orWhere('products.short_description', 'like', "%{$search}%")
                    ->orWhere('products.description', 'like', "%{$search}%")
                    ->orWhere('products.sku', 'like', "%{$search}%")
                    ->orWhereHas('store', fn ($sq) => $sq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        $selectedCategory = null;
        if ($categorySlug = $request->input('category')) {
            $selectedCategory = Category::where('slug', $categorySlug)->first();
            if ($selectedCategory) {
                $query->where('products.category_id', $selectedCategory->id);
            }
        }

        if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
            $query->where('products.price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $query->where('products.price', '<=', (float) $request->input('max_price'));
        }

        if ($city = $request->input('city')) {
            $query->whereHas('store', fn ($sq) => $sq->where('city', $city));
        }

        if ($request->boolean('flash_sale')) {
            $query->where('products.is_flash_sale', true);
        }

        if ($request->boolean('discount')) {
            $query->whereNotNull('products.original_price')
                ->whereColumn('products.original_price', '>', 'products.price');
        }

        if ($request->boolean('in_stock')) {
            $query->where('products.stock', '>', 0);
        }

        if ($request->filled('rating') && is_numeric($request->input('rating'))) {
            $minRating = (float) $request->input('rating');
            $query->whereRaw(
                '(SELECT COALESCE(AVG(reviews.rating), 0) FROM reviews WHERE reviews.product_id = products.id) >= ?',
                [$minRating]
            );
        }

        $sort = $request->input('sort', 'bestseller');
        match ($sort) {
            'latest' => $query->orderByDesc('products.created_at'),
            'price_asc' => $query->orderBy('products.price'),
            'price_desc' => $query->orderByDesc('products.price'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count'),
            default => $query->orderByDesc('products.sold_count')->orderByDesc('products.created_at'),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->get();

        $cities = Store::active()->distinct()->orderBy('city')->pluck('city');

        return view('storefront.catalog', compact(
            'products',
            'categories',
            'cities',
            'selectedCategory',
            'sort'
        ));
    }

    public function show(string $slug): View
    {
        $product = Product::active()
            ->where('slug', $slug)
            ->with(['store', 'category'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->firstOrFail();

        $storeStats = [
            'products_count' => $product->store->products()->where('is_active', true)->count(),
            'total_sold' => (int) $product->store->products()->sum('sold_count'),
            'avg_rating' => round((float) ($product->store->reviews()->avg('rating') ?? 0), 1),
        ];

        $reviews = $product->reviews()
            ->with('user')
            ->latest()
            ->paginate(6);

        $ratingBreakdown = [];
        $totalReviews = max($product->review_total, 1);
        for ($star = 5; $star >= 1; $star--) {
            $count = $product->reviews()->where('rating', $star)->count();
            $ratingBreakdown[$star] = [
                'count' => $count,
                'percent' => (int) round(($count / $totalReviews) * 100),
            ];
        }

        $isWishlisted = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->exists()
            : false;

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['store', 'category'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();

        return view('storefront.product-detail', compact(
            'product',
            'storeStats',
            'reviews',
            'ratingBreakdown',
            'isWishlisted',
            'relatedProducts'
        ));
    }

    public function store(Request $request, string $slug): View
    {
        $store = Store::active()
            ->where('slug', $slug)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->firstOrFail();

        $query = $store->products()
            ->where('is_active', true)
            ->with(['category', 'store'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        $sort = $request->input('sort', 'bestseller');
        match ($sort) {
            'latest' => $query->orderByDesc('created_at'),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->orderByDesc('sold_count'),
        };

        $products = $query->paginate(12)->withQueryString();
        $storeCategories = Category::whereHas('products', fn ($q) => $q->where('store_id', $store->id)->where('is_active', true))
            ->orderBy('name')
            ->get();
        $totalSold = (int) $store->products()->sum('sold_count');

        return view('storefront.store', compact('store', 'products', 'storeCategories', 'totalSold', 'sort'));
    }
}
