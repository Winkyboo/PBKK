@extends('layouts.storefront')

@section('title', ($selectedCategory ? $selectedCategory->name . ' — ' : 'Katalog Produk — ') . 'FolkShop')

@section('content')
<div class="container pt-4">
    {{-- Breadcrumb & Page Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <nav aria-label="breadcrumb" class="mb-1">
                <ol class="breadcrumb fs-caption mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-warm-muted">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}" class="text-decoration-none text-warm-muted">Katalog</a></li>
                    @if($selectedCategory)
                        <li class="breadcrumb-item active text-ink fw-semibold">{{ $selectedCategory->name }}</li>
                    @endif
                </ol>
            </nav>
            <h1 class="fs-h1 mb-0">{{ $selectedCategory ? $selectedCategory->name : 'Katalog Produk' }}</h1>
        </div>
    </div>

    {{-- Horizontal Category Pills --}}
    <div class="fs-category-pills mb-4">
        <a href="{{ route('catalog.index', request()->except(['category', 'page'])) }}"
           class="fs-cat-pill {{ !request('category') ? 'active' : '' }}" data-catalog-loading-trigger>
            Semua Kategori
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('catalog.index', array_merge(request()->except(['category', 'page']), ['category' => $cat->slug])) }}"
               class="fs-cat-pill {{ request('category') === $cat->slug ? 'active' : '' }}" data-catalog-loading-trigger>
                <i class="bi {{ $cat->icon }}"></i>
                <span>{{ $cat->name }}</span>
                <span class="tabular-nums opacity-75">({{ $cat->products_count }})</span>
            </a>
        @endforeach
    </div>

    {{-- 12-Column Layout: Sidebar Filter (3 cols) + Product Grid (9 cols, 4 cards/row on desktop) --}}
    <div class="row g-4">
        <aside class="col-lg-3 d-none d-lg-block">
            <div class="fs-card p-3 sticky-top" style="top: 84px;">
                @include('storefront.partials.catalog-filters', ['formId' => 'desktopFilterForm'])
            </div>
        </aside>

        <div class="col-lg-9">
            {{-- Sort & Active Filter Summary Bar --}}
            <div class="fs-card p-3 mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-subtle btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileFilterOffcanvas">
                            <i class="bi bi-sliders me-1"></i>Filter
                        </button>
                        <div class="small text-warm-muted tabular-nums">
                            Menampilkan <strong class="text-ink">{{ $products->total() }}</strong> produk
                            @if(request('q'))
                                untuk "<strong class="text-ink">{{ request('q') }}</strong>"
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('catalog.index') }}" method="GET" class="d-flex align-items-center gap-2" data-catalog-loading-trigger>
                        @foreach(request()->except(['sort', 'page']) as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <label for="sortSelect" class="fs-caption text-warm-muted mb-0 d-none d-sm-inline">Urutkan:</label>
                        <select id="sortSelect" name="sort" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()" data-catalog-loading-trigger>
                            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                            <option value="bestseller" {{ $sort === 'bestseller' ? 'selected' : '' }}>Terlaris</option>
                            <option value="rating" {{ $sort === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                        </select>
                    </form>
                </div>

                @php
                    $hasFilters = request()->anyFilled(['q', 'category', 'min_price', 'max_price', 'city', 'rating', 'discount', 'flash_sale', 'in_stock']);
                @endphp
                @if($hasFilters)
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-2 border-top">
                        <span class="fs-caption text-warm-muted">Filter aktif:</span>
                        @if($selectedCategory)
                            <span class="badge badge-soft-primary">{{ $selectedCategory->name }}</span>
                        @endif
                        @if(request('city'))
                            <span class="badge badge-soft-secondary">{{ request('city') }}</span>
                        @endif
                        @if(request('min_price') || request('max_price'))
                            <span class="badge badge-soft-secondary tabular-nums">
                                {{ request('min_price') ? 'Rp '.number_format((float)request('min_price'),0,',','.') : 'Rp 0' }} – {{ request('max_price') ? 'Rp '.number_format((float)request('max_price'),0,',','.') : '∞' }}
                            </span>
                        @endif
                        @if(request('rating'))
                            <span class="badge badge-soft-warning">{{ request('rating') }}★ ke atas</span>
                        @endif
                        @if(request()->boolean('flash_sale'))
                            <span class="badge badge-soft-warning">Promo Terbatas</span>
                        @endif
                        @if(request()->boolean('discount'))
                            <span class="badge badge-soft-warning">Sedang Diskon</span>
                        @endif
                        @if(request()->boolean('in_stock'))
                            <span class="badge badge-soft-success">Stok Tersedia</span>
                        @endif
                        <a href="{{ route('catalog.index') }}" class="fs-caption text-danger fw-semibold text-decoration-none ms-auto">
                            <i class="bi bi-x-lg me-1"></i>Reset Filter
                        </a>
                    </div>
                @endif
            </div>

            {{-- Shimmer Skeleton Loader Placeholder (Shown during Filter / Sort navigation) --}}
            <div id="catalogSkeletonGrid" class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3 d-none" aria-hidden="true">
                @for($s = 0; $s < 8; $s++)
                    <div class="col">
                        <div class="fs-skeleton-card">
                            <div class="fs-skeleton" style="aspect-ratio: 1/1; border-radius: 0;"></div>
                            <div class="p-3">
                                <div class="fs-skeleton mb-2" style="height: 14px; width: 90%;"></div>
                                <div class="fs-skeleton mb-3" style="height: 14px; width: 65%;"></div>
                                <div class="fs-skeleton mb-2" style="height: 18px; width: 55%;"></div>
                                <div class="fs-skeleton" style="height: 12px; width: 70%;"></div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            {{-- Product Grid / Empty State --}}
            <div id="catalogResultsGrid">
                @if($products->isEmpty())
                    <div class="fs-empty-state">
                        <div class="fs-empty-icon"><i class="bi bi-search"></i></div>
                        <h3 class="fs-h3 mb-1">Produk Tidak Ditemukan</h3>
                        <p class="small text-warm-muted mb-4">Coba ubah kata kunci pencarian atau kurangi filter yang sedang aktif.</p>
                        <a href="{{ route('catalog.index') }}" class="btn btn-primary px-4">Reset &amp; Lihat Semua Produk</a>
                    </div>
                @else
                    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
                        @foreach($products as $product)
                            <div class="col">
                                <x-product-card :product="$product" />
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 d-flex justify-content-center">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Mobile Filter Offcanvas --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileFilterOffcanvas" style="background-color:#FFFFFF;">
    <div class="offcanvas-header border-bottom">
        <h6 class="offcanvas-title fs-h3"><i class="bi bi-sliders me-2"></i>Filter Produk</h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        @include('storefront.partials.catalog-filters', ['formId' => 'mobileFilterForm'])
    </div>
</div>
@endsection
