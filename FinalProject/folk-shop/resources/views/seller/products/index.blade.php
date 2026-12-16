@extends('layouts.dashboard')

@section('title', 'Produk Toko — Seller Center')
@section('page_title', 'Kelola Produk Toko')
@section('page_subtitle', 'Tambah, ubah, atur stok, harga diskon, dan status produk toko Anda')

@section('content')
<div class="fs-card p-3 mb-4">
    <form action="{{ route('seller.products.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama produk atau SKU...">
        </div>
        <div class="col-6 col-md-3">
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-warm-sand btn-sm">Filter</button>
            <a href="{{ route('seller.products.create') }}" class="btn btn-primary btn-sm rounded-3">
                <i class="bi bi-plus-lg me-1"></i>Tambah Produk
            </a>
        </div>
    </form>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-folk table-hover align-middle mb-0 small">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Terjual</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-2 border" style="width:48px;height:48px;object-fit:cover;">
                                <div>
                                    <div class="fw-bold text-ink">{{ $product->name }}</div>
                                    <small class="text-warm-muted">SKU: {{ $product->sku }}</small>
                                    @if($product->is_flash_sale)
                                        <span class="badge badge-soft-warning ms-1"><i class="bi bi-lightning-charge-fill"></i> Flash</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>
                            <div class="fw-bold text-primary">@rupiah($product->price)</div>
                            @if($product->original_price)
                                <small class="text-warm-muted text-decoration-line-through">@rupiah($product->original_price)</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $product->stock <= 5 ? 'badge-soft-danger' : 'badge-soft-success' }}">{{ $product->stock }}</span>
                        </td>
                        <td>{{ $product->sold_count }}</td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-5 text-warm-muted">Belum ada produk di toko Anda. Klik "+ Tambah Produk" untuk mulai berjualan!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">{{ $products->links() }}</div>
    @endif
</div>
@endsection
