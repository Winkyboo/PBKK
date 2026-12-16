@extends('layouts.storefront')

@section('title', 'FolkShop — Modern Minimalist Marketplace')

@section('content')
<div class="container pt-4">
    {{-- 1. Compact Hero Banner (Max Height 280px, Radius 14px, Subtle Low-Opacity Decor) --}}
    <section class="mb-4">
        <div class="fs-hero-compact">
            {{-- Low-opacity geometric & commerce motif backdrop (tiket.com inspired) --}}
            <svg class="fs-hero-decor" viewBox="0 0 1200 280" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <defs>
                    <linearGradient id="fsWaveGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.02"/>
                        <stop offset="55%" stop-color="#FFFFFF" stop-opacity="0.08"/>
                        <stop offset="100%" stop-color="#0D9488" stop-opacity="0.12"/>
                    </linearGradient>
                </defs>
                <!-- Soft sweeping background wave -->
                <path d="M0,235 C220,175 430,275 720,190 C940,125 1075,165 1200,95 L1200,280 L0,280 Z" fill="url(#fsWaveGrad)"/>
                <path d="M520,280 C680,175 880,220 1200,40" fill="none" stroke="#FFFFFF" stroke-opacity="0.07" stroke-width="1.5"/>
                <path d="M610,280 C770,190 950,235 1200,90" fill="none" stroke="#FFFFFF" stroke-opacity="0.05" stroke-width="1.5" stroke-dasharray="6 8"/>

                <!-- Concentric subtle rings on the right -->
                <circle cx="1010" cy="140" r="155" fill="none" stroke="#FFFFFF" stroke-opacity="0.055" stroke-width="1.5"/>
                <circle cx="1010" cy="140" r="108" fill="#FFFFFF" fill-opacity="0.025" stroke="#FFFFFF" stroke-opacity="0.07" stroke-width="1.2"/>
                <circle cx="140" cy="260" r="110" fill="#FFFFFF" fill-opacity="0.025"/>

                <!-- Floating low-opacity shopping / voucher / box line-art silhouettes -->
                <g stroke="#FFFFFF" stroke-opacity="0.11" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <!-- Shopping bag silhouette -->
                    <g transform="translate(720 44) rotate(-8)">
                        <rect x="0" y="14" width="42" height="44" rx="7" fill="#FFFFFF" fill-opacity="0.035"/>
                        <path d="M12 14V10a9 9 0 0 1 18 0v4"/>
                    </g>
                    <!-- Ticket / voucher stub silhouette -->
                    <g transform="translate(835 178) rotate(7)">
                        <rect x="0" y="0" width="66" height="36" rx="6" fill="#FFFFFF" fill-opacity="0.035"/>
                        <line x1="20" y1="6" x2="20" y2="30" stroke-dasharray="3 4"/>
                        <line x1="29" y1="14" x2="54" y2="14"/>
                        <line x1="29" y1="22" x2="46" y2="22"/>
                    </g>
                    <!-- Parcel box silhouette -->
                    <g transform="translate(620 185) rotate(-10)">
                        <rect x="0" y="8" width="38" height="32" rx="5" fill="#FFFFFF" fill-opacity="0.03"/>
                        <line x1="0" y1="18" x2="38" y2="18"/>
                        <line x1="19" y1="8" x2="19" y2="40"/>
                    </g>
                    <!-- Price tag silhouette -->
                    <g transform="translate(1110 42) rotate(14)">
                        <path d="M0 10 L10 0 L42 0 L42 28 L10 28 L0 18 Z" fill="#FFFFFF" fill-opacity="0.035"/>
                        <circle cx="12" cy="14" r="2.5"/>
                    </g>
                </g>

                <!-- Subtle sparkle stars -->
                <g fill="#FFFFFF" fill-opacity="0.15">
                    <path d="M685 52 L688 60 L696 63 L688 66 L685 74 L682 66 L674 63 L682 60 Z"/>
                    <path d="M895 48 L897 54 L903 56 L897 58 L895 64 L893 58 L887 56 L893 54 Z"/>
                    <circle cx="790" cy="128" r="2.5"/>
                    <circle cx="575" cy="96" r="2"/>
                    <circle cx="945" cy="235" r="3"/>
                </g>
            </svg>

            <div style="max-width: 560px; position: relative; z-index: 1;">
                <span class="badge bg-white bg-opacity-10 text-white fw-medium mb-3">
                    Koleksi Kurasi Multi-Kategori
                </span>
                <h1 class="fs-h1 text-white mb-2">
                    Belanja Kebutuhan Harian dengan Cepat &amp; Terstruktur
                </h1>
                <p class="small mb-4" style="color: rgba(255, 255, 255, 0.78); max-width: 480px;">
                    Temukan produk pilihan dari toko terverifikasi. Gunakan kode <strong class="text-white">FOLK10</strong> untuk potongan 10% hingga Rp 50.000 saat checkout.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('catalog.index') }}" class="btn btn-light text-ink px-4">
                        Jelajahi Katalog <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('catalog.index', ['flash_sale' => 1]) }}" class="btn btn-outline-light px-3">
                        Promo Terbatas
                    </a>
                </div>
            </div>

            <div class="d-none d-lg-flex flex-column gap-2 text-end flex-shrink-0" style="position: relative; z-index: 1;">
                <div class="px-3 py-2 rounded-3" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);">
                    <div class="fs-caption" style="color: rgba(255,255,255,0.72);">Voucher Aktif Hari Ini</div>
                    <div class="fw-bold text-white tabular-nums mt-1">FOLK10 &middot; HEMAT25K</div>
                </div>
                <div class="fs-caption" style="color: rgba(255,255,255,0.65);">
                    <i class="bi bi-shield-check me-1"></i>Stok real-time &amp; pengiriman per toko
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Horizontal Category Pills --}}
    <section class="mb-4">
        <div class="fs-category-pills">
            <a href="{{ route('catalog.index') }}" class="fs-cat-pill active">
                <i class="bi bi-grid"></i>
                <span>Semua</span>
            </a>
            @foreach($categories as $category)
                <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="fs-cat-pill">
                    <i class="bi {{ $category->icon }}"></i>
                    <span>{{ $category->name }}</span>
                    <span class="text-muted-token tabular-nums">({{ $category->products_count }})</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 3. Promo Terbatas (Flash Deals) --}}
    @if($flashSaleProducts->isNotEmpty())
        <section class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <h2 class="fs-h2 mb-0">Promo Terbatas</h2>
                    <div class="d-inline-flex align-items-center gap-1 ms-1" data-flash-countdown>
                        <span class="fs-timer-box" data-cd-h>00</span>
                        <span class="text-muted-token fw-bold">:</span>
                        <span class="fs-timer-box" data-cd-m>00</span>
                        <span class="text-muted-token fw-bold">:</span>
                        <span class="fs-timer-box" data-cd-s>00</span>
                    </div>
                </div>
                <a href="{{ route('catalog.index', ['flash_sale' => 1]) }}" class="small fw-semibold text-decoration-none">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
                @foreach($flashSaleProducts->take(4) as $product)
                    <div class="col">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 4. Katalog Pilihan (4 Cards/Row) --}}
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-end gap-2 mb-3">
            <div>
                <h2 class="fs-h2 mb-1">Rekomendasi Produk</h2>
                <p class="small text-warm-muted mb-0">Produk terlaris dengan ulasan terbaik dari seluruh kategori</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary btn-sm">
                Semua Katalog <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
            @foreach($recommendedProducts->take(8) as $product)
                <div class="col">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>
    </section>

    {{-- 5. Voucher Promo Minimalis --}}
    @if($activeVouchers->isNotEmpty())
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fs-h2 mb-0">Voucher Belanja</h2>
                <span class="fs-caption text-warm-muted">Salin dan masukkan saat checkout</span>
            </div>
            <div class="row g-3">
                @foreach($activeVouchers as $voucher)
                    <div class="col-md-4">
                        <div class="fs-voucher-card d-flex align-items-center justify-content-between gap-2 h-100">
                            <div class="min-w-0">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary tabular-nums">{{ $voucher->code }}</span>
                                    <span class="fw-semibold small text-ink text-truncate">{{ $voucher->name }}</span>
                                </div>
                                <div class="fs-caption text-warm-muted mt-1 tabular-nums">
                                    Min. belanja @rupiah($voucher->min_purchase)
                                    @if($voucher->type === 'percentage' && $voucher->max_discount)
                                        &middot; Maks. @rupiah($voucher->max_discount)
                                    @endif
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary flex-shrink-0" data-copy-code="{{ $voucher->code }}">
                                Salin
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 6. Toko Terverifikasi --}}
    @if($featuredStores->isNotEmpty())
        <section class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fs-h2 mb-0">Toko Terverifikasi</h2>
                <a href="{{ route('register', ['as' => 'seller']) }}" class="small fw-semibold text-decoration-none">
                    Buka Toko di FolkShop <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-3">
                @foreach($featuredStores as $store)
                    <div class="col-md-4">
                        <div class="fs-card p-3 h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start gap-3">
                                <div class="fs-store-avatar">{{ $store->initials }}</div>
                                <div class="min-w-0">
                                    <div class="d-flex align-items-center gap-1">
                                        <h3 class="fs-h3 mb-0 text-truncate">{{ $store->name }}</h3>
                                        @if($store->is_verified)
                                            <i class="bi bi-patch-check-fill text-success small" title="Toko Terverifikasi"></i>
                                        @endif
                                    </div>
                                    <div class="fs-caption text-warm-muted mt-1 tabular-nums">
                                        {{ $store->city }} &middot; {{ $store->products_count }} Produk
                                        @if($store->reviews_avg_rating)
                                            &middot; <i class="bi bi-star-fill text-warning"></i> {{ number_format($store->reviews_avg_rating, 1) }}
                                        @endif
                                    </div>
                                    <p class="small text-warm-muted mt-2 mb-0" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                        {{ $store->description }}
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3 pt-2 border-top text-end">
                                <a href="{{ route('stores.show', $store->slug) }}" class="btn btn-sm btn-outline-primary">
                                    Kunjungi Toko <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
