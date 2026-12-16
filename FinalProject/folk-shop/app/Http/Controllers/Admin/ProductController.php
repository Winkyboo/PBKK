<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['store', 'category'])->latest();

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"));
        }

        if ($storeId = $request->input('store_id')) {
            $query->where('store_id', $storeId);
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->paginate(12)->withQueryString();
        $stores = Store::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'stores', 'categories'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'stores' => Store::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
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
        ]);

        $sku = ! empty($validated['sku']) ? strtoupper(trim($validated['sku'])) : 'FS-' . strtoupper(Str::random(6));
        $imagePath = $this->handleUpload($request) ?? 'uploads/products/default-product.svg';

        Product::create([
            'store_id' => $validated['store_id'],
            'category_id' => $validated['category_id'],
            'sku' => $sku,
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name']),
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'original_price' => ! empty($validated['original_price']) ? $validated['original_price'] : null,
            'stock' => $validated['stock'],
            'weight_grams' => $validated['weight_grams'],
            'image' => $imagePath,
            'is_flash_sale' => $request->boolean('is_flash_sale'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'stores' => Store::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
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
        ]);

        $data = [
            'store_id' => $validated['store_id'],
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

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$name}\" berhasil dihapus.");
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
