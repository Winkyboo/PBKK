@extends('layouts.dashboard')

@section('title', 'Kelola Produk — Admin FolkShop')
@section('page_title', 'Kelola Semua Produk')
@section('page_subtitle', 'Moderasi dan kelola katalog produk lintas seluruh toko di FolkShop')

@section('content')
<div class="fs-card p-3 mb-4">
    <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-3">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari produk / SKU...">
        </div>
        <div class="col-6 col-md-3">
            <select name="store_id" class="form-select form-select-sm">
                <option value="">Semua Toko</option>
                @foreach($stores as $st)
                    <option value="{{ $st->id }}" {{ (string) request('store_id') === (string) $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3">
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-warm-sand btn-sm">Filter</button>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm rounded-3"><i class="bi bi-plus-lg me-1"></i>Produk</a>
        </div>
    </form>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-folk table-hover align-middle mb-0 small">
            <thead>
                <tr><th>Produk</th><th>Toko</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-2 border" style="width:44px;height:44px;object-fit:cover;">
                                <div>
                                    <div class="fw-bold text-ink">{{ $product->name }}</div>
                                    <small class="text-warm-muted">{{ $product->sku }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->store->name ?? '-' }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td class="fw-bold text-primary">@rupiah($product->price)</td>
                        <td><span class="badge {{ $product->stock <= 5 ? 'badge-soft-danger' : 'badge-soft-success' }}">{{ $product->stock }}</span></td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-warm-muted">Tidak ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">{{ $products->links() }}</div>
    @endif
</div>
@endsection
