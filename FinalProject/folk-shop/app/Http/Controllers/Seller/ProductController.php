<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $store = Auth::user()->store;
        abort_unless($store, 403);

        $query = $store->products()->with('category')->latest();

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"));
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = Category::active()->get();

        return view('seller.products.index', compact('products', 'categories', 'store'));
    }

    public function create(): View
    {
        $categories = Category::active()->get();
        return view('seller.products.form', [
            'product' => new Product(),
            'categories' => $categories,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $store = Auth::user()->store;
        abort_unless($store, 403);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['nullable', 'string', 'max:60', 'unique:products,sku'],
            'name' => ['required', 'string', 'min:3', 'max:180'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'price' => ['required', 'numeric', 'min:500'],
            'original_price' => ['nullable', 'numeric', 'gt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'weight_grams' => ['required', 'integer', 'min:10'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'is_flash_sale' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'original_price.gt' => 'Harga coret (asli) harus lebih besar dari harga jual.',
        ]);

        $sku = ! empty($validated['sku'])
            ? strtoupper(trim($validated['sku']))
            : strtoupper(substr($store->initials, 0, 2)) . '-' . strtoupper(Str::random(6));

        $slug = $this->uniqueSlug($validated['name']);
        $imagePath = $this->handleUpload($request);

        Product::create([
            'store_id' => $store->id,
            'category_id' => $validated['category_id'],
            'sku' => $sku,
            'name' => $validated['name'],
            'slug' => $slug,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'original_price' => ! empty($validated['original_price']) ? $validated['original_price'] : null,
            'stock' => $validated['stock'],
            'weight_grams' => $validated['weight_grams'],
            'image' => $imagePath ?? 'uploads/products/default-product.svg',
            'is_flash_sale' => $request->boolean('is_flash_sale'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('seller.products.index')
            ->with('success', "Produk \"{$validated['name']}\" berhasil ditambahkan ke katalog toko.");
    }

    public function edit(Product $product): View
    {
        $store = Auth::user()->store;
        abort_unless($store && $product->store_id === $store->id, 403);

        $categories = Category::active()->get();

        return view('seller.products.form', [
            'product' => $product,
            'categories' => $categories,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $store = Auth::user()->store;
        abort_unless($store && $product->store_id === $store->id, 403);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:60', 'unique:products,sku,' . $product->id],
            'name' => ['required', 'string', 'min:3', 'max:180'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'price' => ['required', 'numeric', 'min:500'],
            'original_price' => ['nullable', 'numeric', 'gt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'weight_grams' => ['required', 'integer', 'min:10'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'is_flash_sale' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'original_price.gt' => 'Harga coret (asli) harus lebih besar dari harga jual.',
        ]);

        $data = [
            'category_id' => $validated['category_id'],
            'sku' => strtoupper(trim($validated['sku'])),
            'name' => $validated['name'],
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'original_price' => ! empty($validated['original_price']) ? $validated['original_price'] : null,
            'stock' => $validated['stock'],
            'weight_grams' => $validated['weight_grams'],
            'is_flash_sale' => $request->boolean('is_flash_sale'),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($product->name !== $validated['name']) {
            $data['slug'] = $this->uniqueSlug($validated['name'], $product->id);
        }

        if ($uploaded = $this->handleUpload($request)) {
            $data['image'] = $uploaded;
        }

        $product->update($data);

        return redirect()->route('seller.products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $store = Auth::user()->store;
        abort_unless($store && $product->store_id === $store->id, 403);

        $name = $product->name;
        $product->delete();

        return redirect()->route('seller.products.index')
            ->with('success', "Produk \"{$name}\" telah dihapus dari katalog.");
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $i = 1;
        while (Product::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . (++$i);
        }

        return $slug;
    }

    private function handleUpload(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $filename = 'prod-' . time() . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $dest = public_path('uploads/products');
        if (! is_dir($dest)) {
            mkdir($dest, 0775, true);
        }
        $file->move($dest, $filename);

        return 'uploads/products/' . $filename;
    }
}
