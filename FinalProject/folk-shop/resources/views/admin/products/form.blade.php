@extends('layouts.dashboard')

@section('title', ($isEdit ? 'Edit Produk' : 'Tambah Produk') . ' — Admin FolkShop')
@section('page_title', $isEdit ? 'Edit Produk: ' . $product->name : 'Tambah Produk (Admin)')

@section('content')
<div class="fs-card p-4">
    <form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Toko Penjual *</label>
                        <select name="store_id" class="form-select" required>
                            @foreach($stores as $st)
                                <option value="{{ $st->id }}" {{ (string) old('store_id', $product->store_id) === (string) $st->id ? 'selected' : '' }}>{{ $st->name }} ({{ $st->city }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Kategori *</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) old('category_id', $product->category_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold">Nama Produk *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">SKU {{ $isEdit ? '*' : '(Opsional)' }}</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control text-uppercase" {{ $isEdit ? 'required' : '' }}>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Ringkasan Singkat</label>
                        <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Deskripsi Lengkap *</label>
                        <textarea name="description" rows="5" class="form-control" required>{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Harga Jual (Rp) *</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control" min="500" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Harga Coret</label>
                        <input type="number" name="original_price" value="{{ old('original_price', $product->original_price) }}" class="form-control" min="500">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Stok *</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 10) }}" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Berat (g) *</label>
                        <input type="number" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams ?? 250) }}" class="form-control" min="10" required>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-3 rounded-3 bg-sand border mb-3">
                    <label class="form-label small fw-bold">Gambar Produk</label>
                    <img id="adminProdPreview" src="{{ $isEdit ? $product->image_url : asset('uploads/products/default-product.svg') }}" class="rounded-3 border bg-white w-100 mb-2" style="max-height:200px;object-fit:cover;">
                    <input type="file" name="image" accept="image/*" class="form-control form-control-sm" data-image-preview-input="#adminProdPreview">
                </div>
                <div class="p-3 rounded-3 bg-sand border">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="aProdAct" value="1" {{ old('is_active', $isEdit ? $product->is_active : true) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="aProdAct">Produk Aktif</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_flash_sale" id="aProdFlash" value="1" {{ old('is_flash_sale', $product->is_flash_sale) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="aProdFlash">Tampilkan di Flash Deals</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-top mt-4 pt-3 d-flex justify-content-end gap-2">
            <a href="{{ route('admin.products.index') }}" class="btn btn-warm-sand rounded-3">Batal</a>
            <button type="submit" class="btn btn-primary rounded-3 px-4">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' }}</button>
        </div>
    </form>
</div>
@endsection
