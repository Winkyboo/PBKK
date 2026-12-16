@extends('layouts.storefront')

@section('title', 'Checkout — FolkShop')

@section('content')
<div class="container pt-3">
    {{-- Checkout Steps Bar --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h1 class="fs-h1 mb-1">Checkout Pesanan</h1>
            <p class="small text-warm-muted mb-0">Periksa alamat pengiriman, pilih kurir per toko, gunakan voucher, dan selesaikan pesanan</p>
        </div>
        <div class="d-flex align-items-center gap-2 small">
            <span class="badge badge-soft-success px-3 py-2">1. Keranjang</span>
            <i class="bi bi-chevron-right text-warm-muted"></i>
            <span class="badge bg-primary px-3 py-2">2. Pengiriman &amp; Pembayaran</span>
            <i class="bi bi-chevron-right text-warm-muted"></i>
            <span class="badge badge-soft-secondary px-3 py-2">3. Selesai</span>
        </div>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
        @csrf
        <div class="row g-4">
            {{-- Left Column --}}
            <div class="col-lg-8">
                {{-- 1. Alamat Pengiriman --}}
                <div class="fs-card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-ink mb-0"><i class="bi bi-geo-alt-fill text-primary me-2"></i>1. Alamat Pengiriman</h6>
                        @if($addresses->isNotEmpty())
                            <div class="btn-group btn-group-sm" role="group">
                                <input type="radio" class="btn-check" name="address_mode" id="addrModeSaved" value="saved" {{ old('address_mode', 'saved') === 'saved' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary" for="addrModeSaved">Pilih Tersimpan</label>

                                <input type="radio" class="btn-check" name="address_mode" id="addrModeNew" value="new" {{ old('address_mode') === 'new' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary" for="addrModeNew">+ Alamat Baru</label>
                            </div>
                        @else
                            <input type="hidden" name="address_mode" value="new">
                        @endif
                    </div>

                    @if($addresses->isNotEmpty())
                        <div id="savedAddressSection" class="{{ old('address_mode', 'saved') === 'new' ? 'd-none' : '' }}">
                            <div class="row g-2">
                                @foreach($addresses as $idx => $addr)
                                    @php $isAddrChecked = (string) old('shipping_address_id', $addresses->first()->id) === (string) $addr->id; @endphp
                                    <div class="col-md-6">
                                        <label class="d-block p-3 rounded-3 border h-100 js-address-card {{ $isAddrChecked ? 'border-primary bg-sand' : 'bg-white' }}" style="cursor:pointer;">
                                            <div class="d-flex align-items-start gap-2">
                                                <input
                                                    type="radio"
                                                    name="shipping_address_id"
                                                    value="{{ $addr->id }}"
                                                    class="form-check-input mt-1 js-address-radio"
                                                    {{ $isAddrChecked ? 'checked' : '' }}
                                                >
                                                <div class="small">
                                                    <div class="fw-bold text-ink">
                                                        {{ $addr->label }}
                                                        @if($addr->is_default)
                                                            <span class="badge badge-soft-primary ms-1">Utama</span>
                                                        @endif
                                                    </div>
                                                    <div class="fw-semibold mt-1">{{ $addr->recipient_name }} &middot; {{ $addr->phone }}</div>
                                                    <div class="text-warm-muted mt-1">{{ $addr->full_address }}</div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div id="newAddressSection" class="{{ $addresses->isNotEmpty() && old('address_mode', 'saved') !== 'new' ? 'd-none' : '' }}">
                        <div class="row g-3 mt-1">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Label Alamat</label>
                                <input type="text" name="label" value="{{ old('label', 'Rumah') }}" class="form-control form-control-sm" placeholder="Rumah / Kos / Kantor">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Nama Penerima</label>
                                <input type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">No. Telepon</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Alamat Lengkap (Jalan, RT/RW, Patokan)</label>
                                <textarea name="address_line" rows="2" class="form-control form-control-sm" placeholder="Contoh: Jl. Teknik Kimia No. 14, Sukolilo">{{ old('address_line') }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Kota / Kabupaten</label>
                                <input type="text" name="city" value="{{ old('city') }}" class="form-control form-control-sm" placeholder="Surabaya">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Provinsi</label>
                                <input type="text" name="province" value="{{ old('province') }}" class="form-control form-control-sm" placeholder="Jawa Timur">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Kode Pos</label>
                                <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="form-control form-control-sm" placeholder="60111">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Produk Dipesan & Opsi Pengiriman Per Toko --}}
                <div class="fs-card p-4 mb-4">
                    <h6 class="fw-bold text-ink mb-3"><i class="bi bi-box-seam-fill text-primary me-2"></i>2. Rincian Produk &amp; Pengiriman ({{ $groupedByStore->count() }} Toko)</h6>

                    @foreach($groupedByStore as $storeId => $storeItems)
                        @php
                            $store = $storeItems->first()->product->store;
                            $storeSubtotal = $storeItems->sum(fn ($i) => (float) $i->product->price * $i->quantity);
                        @endphp
                        <div class="border rounded-3 mb-3 overflow-hidden">
                            <div class="px-3 py-2 bg-sand border-bottom d-flex justify-content-between align-items-center">
                                <span class="fw-bold small text-ink">
                                    <i class="bi bi-shop text-primary me-1"></i>{{ $store->name }}
                                    <span class="text-warm-muted fw-normal ms-1">({{ $store->city }})</span>
                                </span>
                                <span class="small fw-semibold text-primary">Subtotal: @rupiah($storeSubtotal)</span>
                            </div>

                            <div class="p-3">
                                @foreach($storeItems as $item)
                                    <div class="d-flex align-items-center gap-3 pb-2 mb-2 border-bottom">
                                        <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="rounded-2 border" style="width:54px;height:54px;object-fit:cover;">
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="fw-semibold small text-ink text-truncate">{{ $item->product->name }}</div>
                                            <div class="small text-warm-muted">{{ $item->quantity }} &times; @rupiah($item->product->price)</div>
                                        </div>
                                        <div class="fw-bold small text-ink">@rupiah($item->subtotal)</div>
                                    </div>
                                @endforeach

                                <div class="row g-3 mt-1 align-items-center">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Pilih Layanan Pengiriman</label>
                                        <select name="shipping_methods[{{ $storeId }}]" class="form-select form-select-sm js-shipping-select">
                                            @foreach($shippingOptions as $key => $opt)
                                                <option value="{{ $key }}" data-cost="{{ $opt['cost'] }}" {{ old("shipping_methods.{$storeId}", 'reguler') === $key ? 'selected' : '' }}>
                                                    {{ $opt['label'] }} — @rupiah($opt['cost'])
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Catatan untuk Penjual (Opsional)</label>
                                        <input type="text" name="notes[{{ $storeId }}]" value="{{ old("notes.{$storeId}") }}" class="form-control form-control-sm" placeholder="Contoh: Packing kayu / kirim sore">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- 3. Metode Pembayaran --}}
                <div class="fs-card p-4">
                    <h6 class="fw-bold text-ink mb-3"><i class="bi bi-wallet2 text-primary me-2"></i>3. Metode Pembayaran</h6>
                    <div class="row g-2">
                        @php
                            $methodIcons = [
                                'bank_transfer' => ['bi-bank', 'Verifikasi manual / simulasi VA'],
                                'qris' => ['bi-qr-code-scan', 'Scan QRIS cepat & instan'],
                                'ewallet' => ['bi-phone', 'GoPay, OVO, DANA, ShopeePay'],
                                'cod' => ['bi-cash-coin', 'Bayar tunai saat kurir tiba'],
                            ];
                        @endphp
                        @foreach($paymentMethods as $methodKey => $methodLabel)
                            @php $isPayChecked = old('payment_method', 'qris') === $methodKey; @endphp
                            <div class="col-md-6">
                                <label class="d-flex align-items-center gap-3 p-3 rounded-3 border h-100 js-payment-card {{ $isPayChecked ? 'border-primary bg-sand' : 'bg-white' }}" style="cursor:pointer;">
                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value="{{ $methodKey }}"
                                        class="form-check-input mt-0 js-payment-radio"
                                        {{ $isPayChecked ? 'checked' : '' }}
                                    >
                                    <i class="bi {{ $methodIcons[$methodKey][0] }} fs-4 text-primary"></i>
                                    <div>
                                        <div class="fw-bold small text-ink">{{ $methodLabel }}</div>
                                        <div class="text-warm-muted" style="font-size:0.74rem;">{{ $methodIcons[$methodKey][1] }}</div>
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right Column: Voucher & Grand Summary --}}
            <div class="col-lg-4">
                <div class="fs-card p-4 sticky-top" style="top:84px;">
                    <h2 class="fs-h3 pb-3 border-bottom mb-3">Ringkasan Pesanan</h2>

                    {{-- Voucher Input --}}
                    <div class="mb-3">
                        <label for="voucherCodeInput" class="form-label small fw-semibold">Kode Voucher FolkShop</label>
                        <div class="input-group input-group-sm">
                            <input type="text" id="voucherCodeInput" name="voucher_code" value="{{ old('voucher_code') }}" class="form-control text-uppercase" placeholder="Masukkan kode promo">
                            <button type="button" id="btnApplyVoucher" class="btn btn-outline-primary">Pakai</button>
                        </div>
                        <div id="voucherFeedback" class="small mt-1"></div>

                        @if($activeVouchers->isNotEmpty())
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                @foreach($activeVouchers as $v)
                                    <button type="button" class="btn btn-sm badge-soft-primary border-0 py-1 px-2 js-quick-voucher" data-code="{{ $v->code }}" style="font-size:0.72rem;">
                                        <i class="bi bi-ticket-perforated me-1"></i>{{ $v->code }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Cost Breakdown --}}
                    <div class="border-top pt-3 d-flex flex-column gap-2 small tabular-nums">
                        <div class="d-flex justify-content-between">
                            <span class="text-warm-muted">Subtotal Produk ({{ $cartItems->sum('quantity') }} barang)</span>
                            <strong class="text-ink" id="coSubtotal">@rupiah($grandSubtotal)</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-warm-muted">Total Ongkos Kirim</span>
                            <strong class="text-ink" id="coShipping">@rupiah($defaultShippingTotal)</strong>
                        </div>
                        <div class="d-flex justify-content-between text-success" id="coDiscountRow">
                            <span>Diskon Voucher</span>
                            <strong id="coDiscount">- Rp 0</strong>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-baseline border-top pt-3 mt-3 mb-4 tabular-nums">
                        <span class="fw-semibold text-ink">Total Akhir</span>
                        <span class="fs-4 fw-bold text-ink" id="coGrandTotal">@rupiah($grandSubtotal + $defaultShippingTotal)</span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-lock-fill me-1"></i>Buat Pesanan
                    </button>
                    <div class="text-center small text-warm-muted mt-2">
                        <i class="bi bi-shield-check text-success me-1"></i>Stok dikunci aman saat pesanan dibuat
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const subtotal = {{ (float) $grandSubtotal }};
    let discount = 0;
    const formatRp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    // Toggle saved vs new address
    document.querySelectorAll('input[name="address_mode"]').forEach(radio => {
        radio.addEventListener('change', () => {
            const isNew = document.querySelector('input[name="address_mode"]:checked')?.value === 'new';
            document.getElementById('savedAddressSection')?.classList.toggle('d-none', isNew);
            document.getElementById('newAddressSection')?.classList.toggle('d-none', !isNew);
        });
    });

    const recalcTotals = () => {
        let shipping = 0;
        document.querySelectorAll('.js-shipping-select').forEach(sel => {
            const opt = sel.options[sel.selectedIndex];
            shipping += parseFloat(opt?.dataset.cost || '15000');
        });
        const total = Math.max(0, subtotal + shipping - discount);
        document.getElementById('coShipping').textContent = formatRp(shipping);
        document.getElementById('coDiscount').textContent = '- ' + formatRp(discount);
        document.getElementById('coGrandTotal').textContent = formatRp(total);
    };

    document.querySelectorAll('.js-shipping-select').forEach(sel => sel.addEventListener('change', recalcTotals));
    recalcTotals();

    // Voucher validation via AJAX
    const voucherInput = document.getElementById('voucherCodeInput');
    const feedback = document.getElementById('voucherFeedback');
    const applyVoucher = async () => {
        const code = (voucherInput.value || '').trim();
        if (!code) {
            discount = 0;
            feedback.textContent = '';
            recalcTotals();
            return;
        }
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        try {
            const res = await fetch('{{ route('checkout.validate-voucher') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ code, subtotal })
            });
            const data = await res.json();
            if (data.valid) {
                discount = parseFloat(data.discount || 0);
                feedback.className = 'small mt-1 text-success fw-semibold';
                feedback.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>${data.message} (-${data.discount_formatted})`;
            } else {
                discount = 0;
                feedback.className = 'small mt-1 text-danger';
                feedback.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>${data.message}`;
            }
            recalcTotals();
        } catch (e) {
            feedback.className = 'small mt-1 text-danger';
            feedback.textContent = 'Gagal memvalidasi voucher.';
        }
    };

    // Highlight active saved address & payment cards
    const syncRadioCards = (radioSel, cardSel) => {
        document.querySelectorAll(radioSel).forEach(r => {
            const card = r.closest(cardSel);
            if (!card) return;
            card.classList.toggle('border-primary', r.checked);
            card.classList.toggle('bg-sand', r.checked);
            card.classList.toggle('bg-white', !r.checked);
        });
    };
    document.querySelectorAll('.js-address-radio').forEach(r => r.addEventListener('change', () => syncRadioCards('.js-address-radio', '.js-address-card')));
    document.querySelectorAll('.js-payment-radio').forEach(r => r.addEventListener('change', () => syncRadioCards('.js-payment-radio', '.js-payment-card')));

    document.getElementById('btnApplyVoucher')?.addEventListener('click', applyVoucher);
    document.querySelectorAll('.js-quick-voucher').forEach(btn => {
        btn.addEventListener('click', () => {
            voucherInput.value = btn.dataset.code;
            applyVoucher();
        });
    });
    if (voucherInput && voucherInput.value.trim() !== '') {
        applyVoucher();
    }
});
</script>
@endpush
