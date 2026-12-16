@props(['product', 'showFlashBar' => false, 'showQuickCart' => true])

@php
    $isOutOfStock = $product->stock <= 0;
    $isOwnProduct = auth()->check() && $product->store && $product->store->user_id === auth()->id();

    // PRD Section 3.2: Maximum 1 badge at top-left (Low Visual Noise)
    $singleBadge = null;
    if ($isOutOfStock) {
        $singleBadge = ['label' => 'Stok Habis', 'class' => 'fs-card-badge-oos'];
    } elseif ($product->discount_percent > 0) {
        $singleBadge = ['label' => 'Diskon ' . $product->discount_percent . '%', 'class' => 'fs-card-badge-promo'];
    } elseif ($product->stock <= 5) {
        $singleBadge = ['label' => 'Stok Terbatas', 'class' => 'fs-card-badge-limited'];
    } elseif ($product->is_flash_sale) {
        $singleBadge = ['label' => 'Promo Terbatas', 'class' => 'fs-card-badge-promo'];
    }
@endphp

<div class="fs-product-card {{ $isOutOfStock ? 'is-out-of-stock' : '' }}">
    {{-- 1. Thumbnail (1:1 aspect ratio, #F4F4F5 surface, max 1 badge top-left) --}}
    <a href="{{ route('catalog.show', $product->slug) }}" class="fs-product-thumb d-block text-decoration-none">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @if($singleBadge)
            <span class="fs-card-badge {{ $singleBadge['class'] }}">{{ $singleBadge['label'] }}</span>
        @endif
    </a>

    <div class="p-3 d-flex flex-column flex-grow-1">
        {{-- 2. Product Title (max 2 lines, #18181B) --}}
        <a href="{{ route('catalog.show', $product->slug) }}" class="fs-product-title mb-2">
            {{ $product->name }}
        </a>

        <div class="mt-auto">
            {{-- 3. Price Block (#18181B Bold + muted strikethrough, tabular-nums) --}}
            <div class="d-flex align-items-baseline gap-2 flex-wrap mb-2">
                <span class="fs-price-now">@rupiah($product->price)</span>
                @if($product->original_price && $product->original_price > $product->price)
                    <span class="fs-price-old">@rupiah($product->original_price)</span>
                @endif
            </div>

            {{-- 4. Meta Row (Star #D97706 + Rating + Sold Count, 12px #52525B) --}}
            <div class="fs-meta-row justify-content-between">
                <span class="d-inline-flex align-items-center gap-1 tabular-nums">
                    <i class="bi bi-star-fill"></i>
                    <span class="text-ink fw-semibold">{{ $product->rating_average > 0 ? number_format($product->rating_average, 1) : 'Baru' }}</span>
                    <span>&middot;</span>
                    <span>{{ $product->sold_count }} terjual</span>
                </span>
                @if($product->store?->city)
                    <span class="text-muted-token text-truncate" style="max-width:84px;">{{ $product->store->city }}</span>
                @endif
            </div>

            {{-- 5. Quick Action (Full-width secondary + Keranjang / disabled Stok Habis) --}}
            @if($showQuickCart && !$isOwnProduct)
                <div class="fs-card-quick-action">
                    @if($isOutOfStock)
                        <button type="button" class="btn btn-subtle btn-sm w-100" disabled>
                            Stok Habis
                        </button>
                    @else
                        <form action="{{ route('cart.store') }}" method="POST" class="mb-0">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <input type="hidden" name="action" value="cart">
                            <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                <i class="bi bi-plus-lg me-1"></i>Keranjang
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
