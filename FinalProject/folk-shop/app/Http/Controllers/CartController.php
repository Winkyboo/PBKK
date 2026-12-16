<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cartItems = CartItem::with(['product.store', 'product.category'])
            ->where('user_id', Auth::id())
            ->get()
            ->filter(fn ($item) => $item->product !== null);

        $groupedByStore = $cartItems->groupBy(fn ($item) => $item->product->store_id);

        $selectedItems = $cartItems->where('is_selected', true);
        $selectedSubtotal = (float) $selectedItems->sum(fn ($item) => (float) $item->product->price * $item->quantity);
        $selectedQty = (int) $selectedItems->sum('quantity');
        $allSelected = $cartItems->isNotEmpty() && $cartItems->every(fn ($item) => $item->is_selected);

        return view('customer.cart', compact(
            'cartItems',
            'groupedByStore',
            'selectedSubtotal',
            'selectedQty',
            'allSelected'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'action' => ['nullable', 'in:cart,buy_now'],
        ]);

        $product = Product::active()->with('store')->findOrFail($validated['product_id']);

        if ($product->store->user_id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat membeli produk dari toko Anda sendiri.');
        }

        if ($product->stock <= 0) {
            return back()->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $action = $validated['action'] ?? 'cart';

        if ($action === 'buy_now') {
            CartItem::where('user_id', Auth::id())->update(['is_selected' => false]);
            $qty = min($validated['quantity'], $product->stock);

            if ($cartItem) {
                $cartItem->update(['quantity' => $qty, 'is_selected' => true]);
            } else {
                CartItem::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'is_selected' => true,
                ]);
            }

            return redirect()->route('checkout.index');
        }

        $newQty = ($cartItem ? $cartItem->quantity : 0) + $validated['quantity'];
        if ($newQty > $product->stock) {
            $newQty = $product->stock;
        }

        if ($cartItem) {
            $cartItem->update(['quantity' => $newQty, 'is_selected' => true]);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $newQty,
                'is_selected' => true,
            ]);
        }

        return back()->with('success', "\"{$product->name}\" berhasil ditambahkan ke keranjang belanja.");
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse|JsonResponse
    {
        abort_unless($cartItem->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1'],
            'is_selected' => ['sometimes', 'boolean'],
        ]);

        $product = $cartItem->product;
        if (! $product || ! $product->is_active) {
            $cartItem->delete();
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Produk sudah tidak tersedia dan dihapus dari keranjang.'], 422);
            }
            return redirect()->route('cart.index')->with('error', 'Produk sudah tidak tersedia dan telah dihapus dari keranjang.');
        }

        $updateData = [];
        if (array_key_exists('quantity', $validated)) {
            $updateData['quantity'] = min($validated['quantity'], max(1, $product->stock));
        }
        if (array_key_exists('is_selected', $validated)) {
            $updateData['is_selected'] = (bool) $validated['is_selected'];
        }

        $cartItem->update($updateData);

        if ($request->expectsJson()) {
            $all = CartItem::with('product')->where('user_id', Auth::id())->get();
            $selected = $all->where('is_selected', true);
            $selectedSubtotal = (float) $selected->sum(fn ($i) => $i->product ? (float) $i->product->price * $i->quantity : 0);

            return response()->json([
                'quantity' => $cartItem->quantity,
                'is_selected' => $cartItem->is_selected,
                'item_subtotal' => (float) $product->price * $cartItem->quantity,
                'selected_subtotal' => $selectedSubtotal,
                'selected_qty' => (int) $selected->sum('quantity'),
                'cart_count' => (int) $all->sum('quantity'),
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function toggleSelectAll(Request $request): RedirectResponse
    {
        $selected = $request->boolean('selected');
        $query = CartItem::where('user_id', Auth::id());

        if ($storeId = $request->input('store_id')) {
            $query->whereHas('product', fn ($q) => $q->where('store_id', $storeId));
        }

        $query->update(['is_selected' => $selected]);

        return redirect()->route('cart.index');
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === Auth::id(), 403);
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
