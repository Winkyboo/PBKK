@extends('layouts.storefront')

@section('title', 'Keranjang Belanja — FolkShop')

@section('content')
<div class="container pt-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h1 class="fs-h1 mb-1">Keranjang Belanja</h1>
            <p class="small text-warm-muted mb-0">Item dikelompokkan berdasarkan toko untuk pengiriman yang rapi</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Lanjut Belanja
        </a>
    </div>

    @if($cartItems->isEmpty())
        <div class="fs-empty-state">
            <div class="fs-empty-icon"><i class="bi bi-cart3"></i></div>
            <h2 class="fs-h2 mb-1">Keranjang Belanja Kosong</h2>
            <p class="small text-warm-muted mb-4">Tambahkan produk pilihan Anda dari katalog untuk mulai bertransaksi.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary px-4">Kembali Belanja</a>
        </div>
    @else
        {{-- 2-Column Split: Left ~65% (col-lg-8) + Right ~35% Sticky Order Summary (col-lg-4) --}}
        <div class="row g-4">
            <div class="col-lg-8">
                {{-- Select All Bar --}}
                <div class="fs-card p-3 mb-3 d-flex justify-content-between align-items-center">
                    <form action="{{ route('cart.select-all') }}" method="POST" class="d-flex align-items-center gap-2 mb-0">
                        @csrf
                        <input type="hidden" name="selected" value="{{ $allSelected ? 0 : 1 }}">
                        <button type="submit" class="btn btn-sm {{ $allSelected ? 'btn-primary' : 'btn-outline-primary' }}">
                            <i class="bi {{ $allSelected ? 'bi-check-square-fill' : 'bi-square' }} me-1"></i>
                            {{ $allSelected ? 'Batal Pilih Semua' : 'Pilih Semua' }} ({{ $cartItems->count() }})
                        </button>
                    </form>
                    <span class="small text-warm-muted tabular-nums">Terpilih: <strong class="text-ink" id="cartSelectedCount">{{ $selectedQty }}</strong> barang</span>
                </div>

                @foreach($groupedByStore as $storeId => $storeItems)
                    @php
                        $store = $storeItems->first()->product->store;
                        $storeAllSelected = $storeItems->every(fn ($i) => $i->is_selected);
                    @endphp
                    <div class="fs-card mb-3 overflow-hidden">
                        <div class="px-3 py-2 bg-sand border-bottom d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <form action="{{ route('cart.select-all') }}" method="POST" class="mb-0">
                                    @csrf
                                    <input type="hidden" name="store_id" value="{{ $store->id }}">
                                    <input type="hidden" name="selected" value="{{ $storeAllSelected ? 0 : 1 }}">
                                    <button type="submit" class="btn btn-link p-0 text-primary" title="Pilih semua di toko ini">
                                        <i class="bi {{ $storeAllSelected ? 'bi-check-square-fill' : 'bi-square' }} fs-5"></i>
                                    </button>
                                </form>
                                <a href="{{ route('stores.show', $store->slug) }}" class="fw-semibold text-ink text-decoration-none small d-flex align-items-center gap-1">
                                    <i class="bi bi-shop"></i>
                                    {{ $store->name }}
                                    @if($store->is_verified)
                                        <i class="bi bi-patch-check-fill text-success"></i>
                                    @endif
                                </a>
                                <span class="badge bg-white text-warm-muted border fw-medium">{{ $store->city }}</span>
                            </div>
                        </div>

                        <div>
                            @foreach($storeItems as $item)
                                @php $product = $item->product; @endphp
                                <div class="p-3 {{ !$loop->last ? 'border-bottom' : '' }}" data-cart-row="{{ $item->id }}">
                                    <div class="row align-items-center g-3">
                                        <div class="col-auto">
                                            <input
                                                type="checkbox"
                                                class="form-check-input js-cart-select"
                                                style="width:18px;height:18px;"
                                                data-update-url="{{ route('cart.update', $item) }}"
                                                {{ $item->is_selected ? 'checked' : '' }}
                                                {{ $product->stock <= 0 ? 'disabled' : '' }}
                                            >
                                        </div>
                                        <div class="col-auto">
                                            <a href="{{ route('catalog.show', $product->slug) }}">
                                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-2 border bg-sand" style="width:72px;height:72px;object-fit:cover;{{ $product->stock <= 0 ? 'opacity:0.65;' : '' }}">
                                            </a>
                                        </div>
                                        <div class="col min-w-0">
                                            <a href="{{ route('catalog.show', $product->slug) }}" class="fw-medium text-ink text-decoration-none d-block mb-1 text-truncate">
                                                {{ $product->name }}
                                            </a>
                                            <div class="d-flex align-items-baseline gap-2 flex-wrap">
                                                <span class="fw-bold text-ink tabular-nums">@rupiah($product->price)</span>
                                                @if($product->original_price && $product->original_price > $product->price)
                                                    <span class="fs-price-old">@rupiah($product->original_price)</span>
                                                @endif
                                            </div>
                                            <div class="fs-caption mt-1 tabular-nums {{ $product->stock <= 0 ? 'text-danger' : 'text-warm-muted' }}">
                                                {{ $product->stock <= 0 ? 'Stok Habis' : 'Stok tersedia: ' . $product->stock }}
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-auto d-flex align-items-center justify-content-between justify-content-md-end gap-3">
                                            <div class="input-group input-group-sm" style="width:116px;" data-qty-stepper>
                                                <button type="button" class="btn btn-subtle" data-qty-dec><i class="bi bi-dash"></i></button>
                                                <input
                                                    type="number"
                                                    class="form-control text-center fw-semibold js-cart-qty"
                                                    value="{{ $item->quantity }}"
                                                    min="1"
                                                    max="{{ max(1, $product->stock) }}"
                                                    data-update-url="{{ route('cart.update', $item) }}"
                                                    data-item-id="{{ $item->id }}"
                                                >
                                                <button type="button" class="btn btn-subtle" data-qty-inc><i class="bi bi-plus"></i></button>
                                            </div>

                                            <div class="text-end tabular-nums" style="min-width:110px;">
                                                <div class="fs-caption text-muted-token">Subtotal</div>
                                                <div class="fw-bold text-ink js-item-subtotal" data-item-subtotal="{{ $item->id }}">
                                                    @rupiah($item->subtotal)
                                                </div>
                                            </div>

                                            <form action="{{ route('cart.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari keranjang?')" class="mb-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus item">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Sticky Order Summary (Right 35%) --}}
            <div class="col-lg-4">
                <div class="fs-card p-4 sticky-top" style="top:84px;">
                    <h2 class="fs-h3 pb-3 border-bottom mb-3">Ringkasan Belanja</h2>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-warm-muted">Total Barang Terpilih</span>
                        <strong class="text-ink tabular-nums"><span id="summarySelectedQty">{{ $selectedQty }}</span> item</strong>
                    </div>
                    <div class="d-flex justify-content-between small mb-3">
                        <span class="text-warm-muted">Estimasi Ongkir</span>
                        <span class="text-warm-muted">Dihitung di Checkout</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-baseline pt-3 border-top mb-3">
                        <span class="fw-semibold text-ink">Total Harga</span>
                        <span class="fs-4 fw-bold text-ink tabular-nums" id="summarySubtotal">@rupiah($selectedSubtotal)</span>
                    </div>
                    <p class="fs-caption text-warm-muted mb-3">
                        <i class="bi bi-ticket-perforated me-1"></i>Voucher diskon &amp; kurir per toko tersedia di tahap Checkout.
                    </p>
                    <a
                        href="{{ route('checkout.index') }}"
                        id="btnGoCheckout"
                        class="btn btn-primary w-100 py-2 {{ $selectedQty <= 0 ? 'disabled' : '' }}"
                    >
                        Buat Pesanan (<span id="btnCheckoutCount">{{ $selectedQty }}</span>) <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const formatRp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    const updateCartItem = async (url, payload, itemId) => {
        try {
            const res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify(payload)
            });
            if (!res.ok) {
                window.location.reload();
                return;
            }
            const data = await res.json();
            if (itemId) {
                const subEl = document.querySelector(`[data-item-subtotal="${itemId}"]`);
                if (subEl) subEl.textContent = formatRp(data.item_subtotal);
            }
            document.getElementById('summarySubtotal').textContent = formatRp(data.selected_subtotal);
            document.getElementById('summarySelectedQty').textContent = data.selected_qty;
            document.getElementById('cartSelectedCount').textContent = data.selected_qty;
            document.getElementById('btnCheckoutCount').textContent = data.selected_qty;
            const navBadge = document.getElementById('navCartBadge');
            if (navBadge) navBadge.textContent = data.cart_count;
            const btnCheckout = document.getElementById('btnGoCheckout');
            if (btnCheckout) btnCheckout.classList.toggle('disabled', data.selected_qty <= 0);
        } catch (err) {
            window.location.reload();
        }
    };

    document.querySelectorAll('.js-cart-qty').forEach(input => {
        input.addEventListener('change', () => {
            updateCartItem(input.dataset.updateUrl, { quantity: parseInt(input.value, 10) || 1 }, input.dataset.itemId);
        });
    });

    document.querySelectorAll('.js-cart-select').forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            updateCartItem(checkbox.dataset.updateUrl, { is_selected: checkbox.checked }, null);
        });
    });
});
</script>
@endpush
