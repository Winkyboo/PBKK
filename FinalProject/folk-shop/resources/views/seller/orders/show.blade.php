@extends('layouts.dashboard')

@section('title', 'Pesanan ' . $order->order_code . ' — Seller Center')
@section('page_title', 'Detail Pesanan ' . $order->order_code)
@section('page_subtitle', 'Kelola proses pengiriman dan nomor resi untuk pembeli')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('seller.orders.index') }}" class="btn btn-warm-sand btn-sm rounded-3">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Pesanan Masuk
    </a>
    <a href="{{ route('orders.invoice', $order->order_code) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-3">
        <i class="bi bi-printer me-1"></i>Cetak Invoice
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="fs-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center pb-3 border-bottom mb-3">
                <h6 class="fw-bold text-ink mb-0">Item Pesanan</h6>
                <span class="badge {{ $order->statusBadgeClass() }} px-3 py-2">{{ $order->statusLabel() }}</span>
            </div>
            @foreach($order->items as $item)
                <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
                    <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="rounded-2 border" style="width:60px;height:60px;object-fit:cover;">
                    <div class="flex-grow-1">
                        <div class="fw-bold text-ink">{{ $item->product_name }}</div>
                        <div class="small text-warm-muted">{{ $item->quantity }} &times; @rupiah($item->product_price)</div>
                    </div>
                    <div class="fw-bold">@rupiah($item->subtotal)</div>
                </div>
            @endforeach

            <div class="small ms-auto" style="max-width:300px;">
                <div class="d-flex justify-content-between mb-1"><span class="text-warm-muted">Subtotal</span><span>@rupiah($order->subtotal)</span></div>
                <div class="d-flex justify-content-between mb-1"><span class="text-warm-muted">Ongkir</span><span>@rupiah($order->shipping_cost)</span></div>
                @if($order->discount_amount > 0)
                    <div class="d-flex justify-content-between mb-1 text-success"><span>Diskon Voucher</span><span>-@rupiah($order->discount_amount)</span></div>
                @endif
                <div class="d-flex justify-content-between border-top pt-2 fw-bold fs-6"><span>Total</span><span class="text-primary">@rupiah($order->total_amount)</span></div>
            </div>
        </div>

        <div class="fs-card p-4">
            <h6 class="fw-bold text-ink mb-3">Alamat Tujuan &amp; Pengiriman</h6>
            <div class="small">
                <div class="fw-bold">{{ $order->shipping_recipient }} ({{ $order->shipping_phone }})</div>
                <p class="text-warm-muted mb-2">{{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}</p>
                <div class="p-2 rounded-2 bg-sand">
                    <div><strong>Kurir:</strong> {{ $order->shipping_method }}</div>
                    <div><strong>No. Resi:</strong> {{ $order->tracking_number ?? 'Belum diinput' }}</div>
                    @if($order->customer_note)
                        <div><strong>Catatan Pembeli:</strong> {{ $order->customer_note }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="fs-card p-4 mb-4">
            <h6 class="fw-bold text-ink mb-3">Tindakan Penjual</h6>

            @if($order->status === 'pending_payment')
                <div class="alert alert-warning border-0 small mb-0">
                    <i class="bi bi-hourglass-split me-1"></i>Pesanan masih menunggu pembayaran dari pembeli / verifikasi Admin.
                </div>
            @elseif($order->status === 'processing')
                <form action="{{ route('seller.orders.status', $order) }}" method="POST" class="mb-3">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="action" value="ship">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Masukkan Nomor Resi Pengiriman *</label>
                        <input type="text" name="tracking_number" class="form-control text-uppercase" placeholder="Contoh: JNT-882910442" required minlength="5">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-3">
                        <i class="bi bi-truck me-1"></i>Kirim Pesanan &amp; Simpan Resi
                    </button>
                </form>

                <hr>
                <form action="{{ route('seller.orders.status', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan ke katalog.')">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="action" value="cancel">
                    <input type="text" name="cancel_reason" class="form-control form-control-sm mb-2" placeholder="Alasan pembatalan (opsional)">
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">Batalkan Pesanan</button>
                </form>
            @elseif($order->status === 'shipped')
                <div class="alert alert-info border-0 small mb-3">
                    <i class="bi bi-truck me-1"></i>Pesanan sedang dalam pengiriman (Resi: <strong>{{ $order->tracking_number }}</strong>).
                </div>
                <form action="{{ route('seller.orders.status', $order) }}" method="POST" onsubmit="return confirm('Tandai pesanan ini telah selesai?')">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="action" value="complete">
                    <button type="submit" class="btn btn-success w-100 rounded-3">
                        <i class="bi bi-check2-circle me-1"></i>Tandai Pesanan Selesai
                    </button>
                </form>
            @elseif($order->status === 'completed')
                <div class="alert alert-success border-0 small mb-0">
                    <i class="bi bi-check-circle-fill me-1"></i>Pesanan telah selesai pada {{ $order->completed_at?->format('d M Y, H:i') }}.
                </div>
            @else
                <div class="alert alert-danger border-0 small mb-0">
                    <i class="bi bi-x-circle-fill me-1"></i>Pesanan dibatalkan: {{ $order->cancel_reason }}
                </div>
            @endif
        </div>

        @if($order->payment)
            <div class="fs-card p-4 small">
                <h6 class="fw-bold text-ink mb-2">Status Pembayaran</h6>
                <div class="d-flex justify-content-between mb-1"><span>Metode</span><strong>{{ $order->payment->methodLabel() }}</strong></div>
                <div class="d-flex justify-content-between align-items-center"><span>Status</span><span class="badge {{ $order->payment->statusBadgeClass() }}">{{ $order->payment->statusLabel() }}</span></div>
            </div>
        @endif
    </div>
</div>
@endsection
