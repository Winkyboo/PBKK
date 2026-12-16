@extends('layouts.dashboard')

@section('title', ($isEdit ? 'Edit Produk' : 'Tambah Produk') . ' — Seller Center')
@section('page_title', $isEdit ? 'Edit Produk: ' . $product->name : 'Tambah Produk Baru')
@section('page_subtitle', 'Lengkapi informasi produk, harga, stok, dan foto untuk menarik minat pembeli')

@section('content')
<div class="fs-card p-4">
    <form action="{{ $isEdit ? route('seller.products.update', $product) : route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-bold">Nama Produk *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Kategori *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) old('category_id', $product->category_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">SKU {{ $isEdit ? '*' : '(Opsional, otomatis jika kosong)' }}</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control text-uppercase" {{ $isEdit ? 'required' : '' }} placeholder="Contoh: FS-COF-001">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Ringkasan Singkat</label>
                        <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="form-control" maxlength="255" placeholder="Highlight singkat 1–2 kalimat">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Deskripsi Lengkap *</label>
                        <textarea name="description" rows="6" class="form-control" required>{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Harga Jual (Rp) *</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control" min="500" step="100" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Harga Coret / Asli (Opsional)</label>
                        <input type="number" name="original_price" value="{{ old('original_price', $product->original_price) }}" class="form-control" min="500" step="100" placeholder="Isi jika sedang diskon">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Stok Tersedia *</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 10) }}" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Berat (gram) *</label>
                        <input type="number" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams ?? 250) }}" class="form-control" min="10" required>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="p-3 rounded-3 bg-sand border mb-3">
                    <label class="form-label small fw-bold d-block">Foto Produk</label>
                    <div class="text-center mb-3">
                        <img id="productImgPreview" src="{{ $isEdit ? $product->image_url : asset('uploads/products/default-product.svg') }}" alt="Preview" class="rounded-3 border bg-white" style="width:100%;max-height:220px;object-fit:cover;">
                    </div>
                    <input type="file" name="image" accept="image/*" class="form-control form-control-sm" data-image-preview-input="#productImgPreview">
                    <small class="text-warm-muted d-block mt-1">Format JPG, PNG, WEBP, atau SVG (maks 2 MB).</small>
                </div>

                <div class="p-3 rounded-3 bg-sand border">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="chkProdActive" value="1" {{ old('is_active', $isEdit ? $product->is_active : true) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="chkProdActive">Tampilkan di Katalog (Aktif)</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_flash_sale" id="chkProdFlash" value="1" {{ old('is_flash_sale', $product->is_flash_sale) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="chkProdFlash">Ikutkan Flash Deals</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-top mt-4 pt-3 d-flex justify-content-end gap-2">
            <a href="{{ route('seller.products.index') }}" class="btn btn-warm-sand rounded-3">Batal</a>
            <button type="submit" class="btn btn-primary rounded-3 px-4">
                <i class="bi bi-check2-circle me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' }}
            </button>
        </div>
    </form>
</div>
@endsection
