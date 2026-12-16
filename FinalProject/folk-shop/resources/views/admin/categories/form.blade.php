@extends('layouts.dashboard')

@section('title', ($isEdit ? 'Edit Kategori' : 'Tambah Kategori') . ' — Admin FolkShop')
@section('page_title', $isEdit ? 'Edit Kategori: ' . $category->name : 'Tambah Kategori Baru')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="fs-card p-4">
            <form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST">
                @csrf
                @if($isEdit) @method('PUT') @endif

                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Kategori *</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label class="form-label small fw-bold">Ikon Bootstrap Icons *</label>
                        <input type="text" name="icon" value="{{ old('icon', $category->icon ?? 'bi-grid') }}" class="form-control" placeholder="bi-laptop, bi-bag-heart, bi-cup-hot" required>
                        <small class="text-warm-muted">Contoh: <code>bi-laptop</code>, <code>bi-bag-heart</code>, <code>bi-house-heart</code>, <code>bi-cup-hot</code></small>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Urutan Tampil</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="form-control" min="0">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="is_active" id="chkCatActive" value="1" {{ old('is_active', $isEdit ? $category->is_active : true) ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold" for="chkCatActive">Kategori Aktif di Storefront</label>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-warm-sand rounded-3">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Kategori' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
