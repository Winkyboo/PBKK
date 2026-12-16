<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $wishlists = Wishlist::with(['product.store', 'product.category'])
            ->where('user_id', Auth::id())
            ->whereHas('product', fn ($q) => $q->active())
            ->latest()
            ->paginate(12);

        return view('customer.wishlist', compact('wishlists'));
    }

    public function toggle(Product $product): RedirectResponse
    {
        $existing = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', "\"{$product->name}\" dihapus dari Wishlist.");
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', "\"{$product->name}\" ditambahkan ke Wishlist.");
    }
}
