@extends('layouts.storefront')

@section('title', $store->name . ' — Toko Resmi FolkShop')

@section('content')
<div class="container pt-4">
    {{-- Store Header Card --}}
    <div class="fs-hero-slide p-4 mb-4" style="min-height:auto;">
        <svg class="fs-hero-decor" viewBox="0 0 1200 220" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <path d="M0,190 C280,140 520,215 840,140 C1020,98 1120,120 1200,72 L1200,220 L0,220 Z" fill="#FFFFFF" fill-opacity="0.045"/>
            <circle cx="1040" cy="95" r="130" fill="none" stroke="#FFFFFF" stroke-opacity="0.06" stroke-width="1.5"/>
            <circle cx="1040" cy="95" r="84" fill="#FFFFFF" fill-opacity="0.025" stroke="#FFFFFF" stroke-opacity="0.07" stroke-width="1.2"/>
            <path d="M740 42 L742 48 L748 50 L742 52 L740 58 L738 52 L732 50 L738 48 Z" fill="#FFFFFF" fill-opacity="0.14"/>
        </svg>
        <div class="row align-items-center g-3">
            <div class="col-lg-7 d-flex align-items-center gap-3">
                <div class="fs-store-avatar bg-white text-ink" style="width:64px;height:64px;font-size:1.3rem;">
                    {{ $store->initials }}
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h1 class="fs-h1 mb-0 text-white" style="font-size:24px;line-height:30px;">{{ $store->name }}</h1>
                        @if($store->is_verified)
                            <span class="badge badge-soft-success"><i class="bi bi-patch-check-fill me-1"></i>Official Store</span>
                        @endif
                    </div>
                    <div class="small mt-1" style="color: rgba(255,255,255,0.72);">
                        <i class="bi bi-geo-alt me-1"></i>{{ $store->city }}
                        @if($store->phone) &middot; <i class="bi bi-telephone me-1"></i>{{ $store->phone }} @endif
                    </div>
                    @if($store->description)
                        <p class="small mt-2 mb-0" style="color: rgba(255,255,255,0.78);">{{ $store->description }}</p>
                    @endif
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);">
                            <div class="fs-5 fw-bold text-white tabular-nums">{{ $store->products_count }}</div>
                            <div class="fs-caption" style="color: rgba(255,255,255,0.7);">Produk</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);">
                            <div class="fs-5 fw-bold text-white tabular-nums">{{ $totalSold }}</div>
                            <div class="fs-caption" style="color: rgba(255,255,255,0.7);">Terjual</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);">
                            <div class="fs-5 fw-bold text-warning tabular-nums">
                                <i class="bi bi-star-fill me-1"></i>{{ $store->reviews_avg_rating ? number_format($store->reviews_avg_rating, 1) : 'Baru' }}
                            </div>
                            <div class="fs-caption tabular-nums" style="color: rgba(255,255,255,0.7);">{{ $store->reviews_count }} Ulasan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Store Search & Filter Bar --}}
    <div class="fs-card p-3 mb-4">
        <form action="{{ route('stores.show', $store->slug) }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari produk di {{ $store->name }}...">
            </div>
            <div class="col-6 col-md-3">
                <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kategori Toko</option>
                    @foreach($storeCategories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="bestseller" {{ $sort === 'bestseller' ? 'selected' : '' }}>Terlaris</option>
                    <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Cari</button>
            </div>
        </form>
    </div>

    @if($products->isEmpty())
        <div class="fs-empty-state">
            <div class="fs-empty-icon"><i class="bi bi-box-seam"></i></div>
            <h3 class="fs-h3 mb-1">Belum Ada Produk yang Cocok</h3>
            <p class="small text-warm-muted mb-3">Coba hapus kata kunci pencarian atau pilih kategori lain.</p>
            <a href="{{ route('stores.show', $store->slug) }}" class="btn btn-outline-primary btn-sm">Tampilkan Semua Produk Toko</a>
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
            @foreach($products as $product)
                <div class="col">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $products->links() }}</div>
    @endif
</div>
@endsection
