@extends('layouts.storefront')

@section('title', $product->name . ' — FolkShop')

@section('content')
@php
    $isOutOfStock = $product->stock <= 0;
    $isOwnProduct = auth()->check() && $product->store->user_id === auth()->id();
@endphp

<div class="container pt-4">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb fs-caption mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-warm-muted">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="text-decoration-none text-warm-muted">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active text-ink fw-semibold text-truncate" style="max-width:280px;">{{ $product->name }}</li>
        </ol>
    </nav>

    {{-- Top 2-Column Split (50% Gallery / 50% Product Details & Actions) --}}
    <div class="fs-card p-3 p-md-4 mb-4">
        <div class="row g-4 g-lg-5">
            {{-- Left (50%): Main Photo Gallery + Thumbnail Strip --}}
            <div class="col-lg-6">
                <div class="position-relative rounded-3 overflow-hidden border bg-sand mb-3 {{ $isOutOfStock ? 'is-out-of-stock' : '' }}" style="aspect-ratio:1/1;">
                    <img
                        id="mainProductPhoto"
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        class="w-100 h-100 object-fit-cover"
                        style="transition: transform 0.25s ease; {{ $isOutOfStock ? 'opacity:0.65;' : '' }}"
                    >
                    @if($isOutOfStock)
                        <span class="fs-card-badge fs-card-badge-oos">Stok Habis</span>
                    @elseif($product->discount_percent > 0)
                        <span class="fs-card-badge fs-card-badge-promo">Diskon {{ $product->discount_percent }}%</span>
                    @elseif($product->stock <= 5)
                        <span class="fs-card-badge fs-card-badge-limited">Stok Terbatas</span>
                    @endif
                </div>

                {{-- Thumbnail Selector --}}
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="fs-gallery-thumb active" data-gallery-thumb data-src="{{ $product->image_url }}" data-zoom="scale(1)" title="Tampilan Utama">
                        <img src="{{ $product->image_url }}" alt="Tampilan Utama">
                    </button>
                    <button type="button" class="fs-gallery-thumb" data-gallery-thumb data-src="{{ $product->image_url }}" data-zoom="scale(1.18)" title="Detail Zoom">
                        <img src="{{ $product->image_url }}" alt="Detail Zoom" style="transform: scale(1.22);">
                    </button>
                    <button type="button" class="fs-gallery-thumb" data-gallery-thumb data-src="{{ $product->image_url }}" data-zoom="scale(1.08) translateY(-3%)" title="Sudut Produk">
                        <img src="{{ $product->image_url }}" alt="Sudut Produk" style="transform: scale(1.1) translateY(-4%);">
                    </button>
                </div>
            </div>

            {{-- Right (50%): Title, Rating, Price, Variant Selector, Qty Stepper, CTAs --}}
            <div class="col-lg-6 d-flex flex-column">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="badge badge-soft-secondary text-decoration-none">
                        {{ $product->category->name }}
                    </a>
                    @if(!$isOutOfStock)
                        <span class="badge badge-soft-success"><i class="bi bi-check-circle-fill me-1"></i>Stok Tersedia</span>
                    @else
                        <span class="badge badge-soft-danger">Stok Habis</span>
                    @endif
                </div>

                <h1 class="fs-h1 mb-2">{{ $product->name }}</h1>

                <div class="d-flex flex-wrap align-items-center gap-3 fs-caption text-warm-muted mb-3 pb-3 border-bottom tabular-nums">
                    <span class="d-inline-flex align-items-center gap-1">
                        <i class="bi bi-star-fill text-warning"></i>
                        <strong class="text-ink">{{ $product->rating_average > 0 ? number_format($product->rating_average, 1) : 'Baru' }}</strong>
                        <span>({{ $product->review_total }} ulasan)</span>
                    </span>
                    <span>&middot;</span>
                    <span><strong class="text-ink">{{ $product->sold_count }}</strong> terjual</span>
                    <span>&middot;</span>
                    <span>SKU: <span class="text-ink fw-semibold">{{ $product->sku }}</span></span>
                </div>

                {{-- Clean Minimalist Price Block --}}
                <div class="p-3 rounded-3 bg-sand mb-3">
                    <div class="d-flex align-items-baseline flex-wrap gap-2">
                        <span class="fw-bold text-ink tabular-nums" style="font-size:28px;line-height:34px;">@rupiah($product->price)</span>
                        @if($product->original_price && $product->original_price > $product->price)
                            <span class="fs-price-old" style="font-size:14px;">@rupiah($product->original_price)</span>
                            <span class="badge badge-soft-warning tabular-nums">Hemat @rupiah($product->original_price - $product->price)</span>
                        @endif
                    </div>
                    <div class="fs-caption text-warm-muted mt-2 tabular-nums">
                        <i class="bi bi-truck me-1 text-ink"></i>Dikirim dari <strong class="text-ink">{{ $product->store->city }}</strong> &middot; Berat {{ $product->weight_grams }}g &middot; Ongkir mulai Rp 10.000
                    </div>
                </div>

                @if($product->short_description)
                    <p class="small text-warm-muted mb-3">{{ $product->short_description }}</p>
                @endif

                {{-- Variant / Packaging Selector (Real-time stock validation preview) --}}
                <div class="mb-3">
                    <div class="fs-caption text-ink fw-semibold mb-2">Pilih Varian / Kemasan</div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="fs-variant-pill active" data-variant-pill data-stock="{{ $product->stock }}">
                            Standar ({{ $product->stock > 0 ? 'Tersedia' : 'Habis' }})
                        </button>
                        @if($product->stock > 1)
                            <button type="button" class="fs-variant-pill" data-variant-pill data-stock="{{ max(1, (int) floor($product->stock / 2)) }}">
                                Gift Box Edition
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Purchase Form / Out-of-Stock Disabled CTA --}}
                @if($isOwnProduct)
                    <div class="alert alert-light border rounded-3 small d-flex align-items-center justify-content-between mt-auto">
                        <span><i class="bi bi-info-circle me-2"></i>Ini adalah produk dari toko Anda sendiri.</span>
                        <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-sm btn-primary">Edit Produk</a>
                    </div>
                @else
                    <form action="{{ route('cart.store') }}" method="POST" class="mt-auto">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <label for="detailQtyInput" class="fs-caption fw-semibold text-ink mb-0">Jumlah</label>
                            <div class="input-group input-group-sm" style="width:128px;" data-qty-stepper>
                                <button type="button" class="btn btn-subtle" data-qty-dec {{ $isOutOfStock ? 'disabled' : '' }}><i class="bi bi-dash"></i></button>
                                <input id="detailQtyInput" type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}" class="form-control text-center fw-semibold" {{ $isOutOfStock ? 'disabled' : '' }}>
                                <button type="button" class="btn btn-subtle" data-qty-inc {{ $isOutOfStock ? 'disabled' : '' }}><i class="bi bi-plus"></i></button>
                            </div>
                            <span id="variantStockText" class="fs-caption fw-semibold tabular-nums {{ $isOutOfStock ? 'text-danger' : 'text-success' }}">
                                {{ $isOutOfStock ? 'Stok Habis' : 'Tersisa ' . $product->stock . ' buah' }}
                            </span>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button
                                id="btnAddToCart"
                                type="submit"
                                name="action"
                                value="cart"
                                class="btn btn-primary px-4 py-2 flex-grow-1"
                                {{ $isOutOfStock ? 'disabled' : '' }}
                            >
                                @if($isOutOfStock)
                                    Stok Habis
                                @else
                                    <i class="bi bi-cart-plus me-1"></i>Tambah ke Keranjang
                                @endif
                            </button>
                            <button
                                id="btnBuyNow"
                                type="submit"
                                name="action"
                                value="buy_now"
                                class="btn btn-outline-primary px-4 py-2 flex-grow-1"
                                {{ $isOutOfStock ? 'disabled' : '' }}
                            >
                                Beli Langsung
                            </button>
                        </div>
                    </form>
                @endif

                {{-- Wishlist Toggle & Security Meta --}}
                <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                    <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm {{ $isWishlisted ? 'btn-outline-danger' : 'btn-subtle' }}">
                            <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>
                            {{ $isWishlisted ? 'Tersimpan di Wishlist' : 'Simpan ke Wishlist' }}
                        </button>
                    </form>
                    <span class="fs-caption text-warm-muted"><i class="bi bi-shield-check text-success me-1"></i>Garansi Transaksi Aman</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Store Summary Strip --}}
    <div class="fs-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="fs-store-avatar" style="width:48px;height:48px;">{{ $product->store->initials }}</div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h3 class="fs-h3 mb-0">{{ $product->store->name }}</h3>
                        @if($product->store->is_verified)
                            <span class="badge badge-soft-success"><i class="bi bi-patch-check-fill me-1"></i>Terverifikasi</span>
                        @endif
                    </div>
                    <div class="fs-caption text-warm-muted mt-1 tabular-nums">
                        <i class="bi bi-geo-alt me-1"></i>{{ $product->store->city }}
                        &middot; {{ $storeStats['products_count'] }} Produk
                        &middot; {{ $storeStats['total_sold'] }} Terjual
                        &middot; <i class="bi bi-star-fill text-warning"></i> {{ $storeStats['avg_rating'] > 0 ? number_format($storeStats['avg_rating'], 1) : 'Baru' }}
                    </div>
                </div>
            </div>
            <a href="{{ route('stores.show', $product->store->slug) }}" class="btn btn-outline-primary btn-sm px-3">
                Kunjungi Toko <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    {{-- 3-Tab Section: Deskripsi | Spesifikasi (2-Col Table) | Ulasan --}}
    <div class="fs-card p-3 p-md-4 mb-5">
        <ul class="nav nav-tabs mb-4" id="productDetailTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="desc-tab" data-bs-toggle="tab" data-bs-target="#descPane" type="button">
                    Deskripsi
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="spec-tab" data-bs-toggle="tab" data-bs-target="#specPane" type="button">
                    Spesifikasi
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link tabular-nums" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviewsPane" type="button">
                    Ulasan ({{ $product->review_total }})
                </button>
            </li>
        </ul>

        <div class="tab-content">
            {{-- Tab 1: Deskripsi --}}
            <div class="tab-pane fade show active" id="descPane">
                <div class="text-warm-muted" style="white-space: pre-line; line-height: 1.75; max-width: 780px;">{{ $product->description }}</div>
            </div>

            {{-- Tab 2: Spesifikasi (2-Column Table) --}}
            <div class="tab-pane fade" id="specPane">
                <div class="table-responsive" style="max-width: 640px;">
                    <table class="table table-bordered small mb-0 tabular-nums">
                        <tbody>
                            <tr><th class="bg-sand text-warm-muted fw-semibold" style="width:38%;">Kategori</th><td class="text-ink fw-medium">{{ $product->category->name }}</td></tr>
                            <tr><th class="bg-sand text-warm-muted fw-semibold">SKU</th><td class="text-ink fw-medium">{{ $product->sku }}</td></tr>
                            <tr><th class="bg-sand text-warm-muted fw-semibold">Berat Kemasan</th><td class="text-ink fw-medium">{{ $product->weight_grams }} gram</td></tr>
                            <tr><th class="bg-sand text-warm-muted fw-semibold">Ketersediaan Stok</th><td class="text-ink fw-medium">{{ $product->stock }} unit</td></tr>
                            <tr><th class="bg-sand text-warm-muted fw-semibold">Toko Penjual</th><td class="text-ink fw-medium">{{ $product->store->name }}</td></tr>
                            <tr><th class="bg-sand text-warm-muted fw-semibold">Dikirim Dari</th><td class="text-ink fw-medium">{{ $product->store->city }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tab 3: Ulasan --}}
            <div class="tab-pane fade" id="reviewsPane">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-sand text-center">
                            <div class="fw-bold text-ink tabular-nums" style="font-size:36px;line-height:42px;">{{ number_format($product->rating_average, 1) }}</div>
                            <div class="mb-1 text-warning">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= round($product->rating_average) ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </div>
                            <div class="fs-caption text-warm-muted mb-3 tabular-nums">Berdasarkan {{ $product->review_total }} ulasan</div>

                            @foreach($ratingBreakdown as $star => $info)
                                <div class="d-flex align-items-center gap-2 fs-caption mb-1 tabular-nums">
                                    <span style="width:28px;">{{ $star }}★</span>
                                    <div class="progress flex-grow-1" style="height:6px;background:#E4E4E7;">
                                        <div class="progress-bar" style="width: {{ $info['percent'] }}%; background-color: var(--accent-highlight);"></div>
                                    </div>
                                    <span class="text-warm-muted" style="width:24px;">{{ $info['count'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-8">
                        @if($reviews->isEmpty())
                            <div class="text-center py-4 text-warm-muted small">
                                <i class="bi bi-chat-square-text fs-3 d-block mb-2"></i>
                                Belum ada ulasan untuk produk ini.
                            </div>
                        @else
                            <div class="d-flex flex-column gap-3">
                                @foreach($reviews as $review)
                                    <div class="pb-3 border-bottom">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <div class="fw-semibold text-ink small">{{ $review->user->name ?? 'Pembeli FolkShop' }}</div>
                                            <small class="fs-caption text-muted-token">{{ $review->created_at->format('d M Y') }}</small>
                                        </div>
                                        <div class="text-warning fs-caption mb-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                            @endfor
                                        </div>
                                        <p class="small text-warm-muted mb-0">{{ $review->comment }}</p>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-3">{{ $reviews->links() }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($relatedProducts->isNotEmpty())
        <section class="mb-4">
            <h2 class="fs-h2 mb-3">Produk Serupa</h2>
            <div class="row row-cols-2 row-cols-md-4 g-3 g-md-4">
                @foreach($relatedProducts as $relProduct)
                    <div class="col">
                        <x-product-card :product="$relProduct" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
