@extends('layouts.storefront')

@section('title', 'Pesanan ' . $order->order_code . ' — FolkShop')

@section('content')
<div class="container pt-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <a href="{{ route('orders.index') }}" class="small text-decoration-none text-warm-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pesanan</a>
            <h4 class="font-display fw-bold text-ink mb-0 mt-1">Pesanan {{ $order->order_code }}</h4>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('orders.invoice', $order->order_code) }}" target="_blank" class="btn btn-warm-sand btn-sm rounded-3">
                <i class="bi bi-printer me-1"></i>Cetak Invoice
            </a>
            @if($order->status === 'pending_payment')
                <a href="{{ route('orders.payment', $order->order_code) }}" class="btn btn-primary btn-sm rounded-3">
                    <i class="bi bi-credit-card me-1"></i>Halaman Pembayaran
                </a>
            @endif
            @if($order->status === 'shipped')
                <form action="{{ route('orders.confirm-received', $order->order_code) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa pesanan sudah diterima dengan baik?')">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm rounded-3">
                        <i class="bi bi-check2-circle me-1"></i>Konfirmasi Pesanan Diterima
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Status Timeline --}}
    <div class="fs-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <span class="badge {{ $order->statusBadgeClass() }} px-3 py-2 fs-6">{{ $order->statusLabel() }}</span>
            <span class="small text-warm-muted">Dipesan pada {{ $order->created_at->format('d M Y, H:i') }} WIB</span>
        </div>

        @if($order->status === 'cancelled')
            <div class="alert alert-danger border-0 rounded-3 mb-0 small">
                <i class="bi bi-x-circle-fill me-2"></i>
                <strong>Pesanan Dibatalkan</strong> pada {{ $order->cancelled_at?->format('d M Y, H:i') ?? '-' }}.
                Alasan: {{ $order->cancel_reason ?? 'Dibatalkan.' }}
            </div>
        @else
            @php
                $stepOrder = ['pending_payment' => 1, 'processing' => 2, 'shipped' => 3, 'completed' => 4];
                $currentStep = $stepOrder[$order->status] ?? 1;
            @endphp
            <div class="fs-timeline">
                <div class="fs-timeline-step {{ $currentStep > 1 ? 'is-done' : 'is-active' }}">
                    <div class="fs-timeline-dot"><i class="bi bi-receipt"></i></div>
                    <div class="small fw-bold text-ink">Pesanan Dibuat</div>
                    <div class="text-warm-muted" style="font-size:0.72rem;">{{ $order->created_at->format('d/m H:i') }}</div>
                </div>
                <div class="fs-timeline-step {{ $currentStep > 2 ? 'is-done' : ($currentStep === 2 ? 'is-active' : '') }}">
                    <div class="fs-timeline-dot"><i class="bi bi-box-seam"></i></div>
                    <div class="small fw-bold text-ink">Diproses Penjual</div>
                    <div class="text-warm-muted" style="font-size:0.72rem;">{{ $order->paid_at ? $order->paid_at->format('d/m H:i') : 'Menunggu' }}</div>
                </div>
                <div class="fs-timeline-step {{ $currentStep > 3 ? 'is-done' : ($currentStep === 3 ? 'is-active' : '') }}">
                    <div class="fs-timeline-dot"><i class="bi bi-truck"></i></div>
                    <div class="small fw-bold text-ink">Dikirim</div>
                    <div class="text-warm-muted" style="font-size:0.72rem;">{{ $order->shipped_at ? $order->shipped_at->format('d/m H:i') : '-' }}</div>
                </div>
                <div class="fs-timeline-step {{ $currentStep === 4 ? 'is-done' : '' }}">
                    <div class="fs-timeline-dot"><i class="bi bi-check-lg"></i></div>
                    <div class="small fw-bold text-ink">Selesai</div>
                    <div class="text-warm-muted" style="font-size:0.72rem;">{{ $order->completed_at ? $order->completed_at->format('d/m H:i') : '-' }}</div>
                </div>
            </div>
        @endif
    </div>

    <div class="row g-4">
        {{-- Left Column: Items & Reviews --}}
        <div class="col-lg-8">
            <div class="fs-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center pb-3 border-bottom mb-3">
                    <h6 class="fw-bold text-ink mb-0">
                        <i class="bi bi-shop text-primary me-2"></i>{{ $order->store->name }}
                    </h6>
                    <a href="{{ route('stores.show', $order->store->slug) }}" class="small text-decoration-none">Lihat Toko</a>
                </div>

                @foreach($order->items as $item)
                    <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
                        <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="rounded-3 border" style="width:72px;height:72px;object-fit:cover;">
                        <div class="flex-grow-1">
                            <div class="fw-bold text-ink">{{ $item->product_name }}</div>
                            <div class="small text-warm-muted">{{ $item->quantity }} unit &times; @rupiah($item->product_price)</div>
                        </div>
                        <div class="fw-bold text-ink">@rupiah($item->subtotal)</div>
                    </div>
                @endforeach

                <div class="row justify-content-end">
                    <div class="col-md-6 small d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between">
                            <span class="text-warm-muted">Subtotal Produk</span>
                            <span class="fw-semibold">@rupiah($order->subtotal)</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-warm-muted">Ongkos Kirim ({{ $order->shipping_method }})</span>
                            <span class="fw-semibold">@rupiah($order->shipping_cost)</span>
                        </div>
                        @if($order->discount_amount > 0)
                            <div class="d-flex justify-content-between text-success">
                                <span>Diskon Voucher {{ $order->voucher ? '(' . $order->voucher->code . ')' : '' }}</span>
                                <span class="fw-semibold">- @rupiah($order->discount_amount)</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between border-top pt-2 fs-6">
                            <strong class="text-ink">Total Pembayaran</strong>
                            <strong class="text-primary">@rupiah($order->total_amount)</strong>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Product Reviews Section (only when order completed) --}}
            @if($order->status === 'completed')
                <div class="fs-card p-4" id="ulasan">
                    <h6 class="fw-bold text-ink mb-3"><i class="bi bi-star-fill text-warning me-2"></i>Ulasan &amp; Penilaian Produk</h6>
                    @foreach($order->items as $item)
                        @php $alreadyReviewed = in_array($item->product_id, $reviewedProductIds, true); @endphp
                        <div class="p-3 rounded-3 bg-sand mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold small text-ink">{{ $item->product_name }}</span>
                                @if($alreadyReviewed)
                                    <span class="badge badge-soft-success"><i class="bi bi-check-circle me-1"></i>Sudah Diulas</span>
                                @endif
                            </div>

                            @if($alreadyReviewed)
                                @php $rev = $order->reviews->firstWhere('product_id', $item->product_id); @endphp
                                <div class="text-warning small mb-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= ($rev->rating ?? 5) ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                </div>
                                <p class="small mb-0 text-warm-muted">"{{ $rev->comment }}"</p>
                            @else
                                <form action="{{ route('orders.review', $order->order_code) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold mb-1">Rating</label>
                                            <select name="rating" class="form-select form-select-sm" required>
                                                <option value="5">★★★★★ (5 - Sangat Puas)</option>
                                                <option value="4">★★★★☆ (4 - Puas)</option>
                                                <option value="3">★★★☆☆ (3 - Cukup)</option>
                                                <option value="2">★★☆☆☆ (2 - Kurang)</option>
                                                <option value="1">★☆☆☆☆ (1 - Sangat Kurang)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="form-label small fw-semibold mb-1">Komentar Ulasan</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="comment" class="form-control" placeholder="Bagikan kualitas produk dan layanan penjual..." required minlength="5">
                                                <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Right Column: Shipping & Payment Info --}}
        <div class="col-lg-4 d-flex flex-column gap-4">
            <div class="fs-card p-4">
                <h6 class="fw-bold text-ink mb-3"><i class="bi bi-truck text-primary me-2"></i>Info Pengiriman</h6>
                <div class="small">
                    <div class="fw-bold text-ink">{{ $order->shipping_recipient }}</div>
                    <div class="text-warm-muted mb-2">{{ $order->shipping_phone }}</div>
                    <p class="text-warm-muted mb-2">
                        {{ $order->shipping_address }}, {{ $order->shipping_city }}{{ $order->shipping_province ? ', ' . $order->shipping_province : '' }} {{ $order->shipping_postal_code }}
                    </p>
                    <div class="p-2 rounded-2 bg-sand mt-2">
                        <div><strong>Kurir:</strong> {{ $order->shipping_method }}</div>
                        <div><strong>No. Resi:</strong> {{ $order->tracking_number ?? 'Belum diinput penjual' }}</div>
                    </div>
                    @if($order->customer_note)
                        <div class="mt-2 text-warm-muted"><strong>Catatan:</strong> {{ $order->customer_note }}</div>
                    @endif
                </div>
            </div>

            <div class="fs-card p-4">
                <h6 class="fw-bold text-ink mb-3"><i class="bi bi-credit-card text-primary me-2"></i>Info Pembayaran</h6>
                @if($order->payment)
                    <div class="small d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between">
                            <span class="text-warm-muted">Kode Bayar</span>
                            <code>{{ $order->payment->payment_code }}</code>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-warm-muted">Metode</span>
                            <strong>{{ $order->payment->methodLabel() }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-warm-muted">Status</span>
                            <span class="badge {{ $order->payment->statusBadgeClass() }}">{{ $order->payment->statusLabel() }}</span>
                        </div>
                        @if($order->payment->notes)
                            <div class="p-2 rounded-2 bg-sand text-warm-muted mt-1">{{ $order->payment->notes }}</div>
                        @endif
                    </div>
                @endif

                @if($order->status === 'pending_payment')
                    <hr>
                    <form action="{{ route('orders.cancel', $order->order_code) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini? Stok produk akan dikembalikan.')">
                        @csrf
                        <input type="hidden" name="cancel_reason" value="Dibatalkan oleh pembeli sebelum pembayaran.">
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3">
                            <i class="bi bi-x-circle me-1"></i>Batalkan Pesanan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
