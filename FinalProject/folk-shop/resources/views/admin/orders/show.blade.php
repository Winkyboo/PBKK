@extends('layouts.dashboard')

@section('title', 'Pesanan ' . $order->order_code . ' — Admin FolkShop')
@section('page_title', 'Detail Pesanan ' . $order->order_code)

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-warm-sand btn-sm rounded-3">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <a href="{{ route('orders.invoice', $order->order_code) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-3">
        <i class="bi bi-printer me-1"></i>Cetak Invoice
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="fs-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <div>
                    <div class="fw-bold text-ink">Toko: {{ $order->store->name }}</div>
                    <small class="text-warm-muted">Pembeli: {{ $order->user->name }} ({{ $order->user->email }})</small>
                </div>
                <span class="badge {{ $order->statusBadgeClass() }} px-3 py-2">{{ $order->statusLabel() }}</span>
            </div>

            @foreach($order->items as $item)
                <div class="d-flex align-items-center gap-3 pb-2 mb-2 border-bottom">
                    <img src="{{ $item->image_url }}" class="rounded-2 border" style="width:54px;height:54px;object-fit:cover;">
                    <div class="flex-grow-1">
                        <div class="fw-bold small text-ink">{{ $item->product_name }}</div>
                        <small class="text-warm-muted">{{ $item->quantity }} &times; @rupiah($item->product_price)</small>
                    </div>
                    <div class="fw-bold small">@rupiah($item->subtotal)</div>
                </div>
            @endforeach

            <div class="small ms-auto mt-3" style="max-width:300px;">
                <div class="d-flex justify-content-between mb-1"><span>Subtotal</span><span>@rupiah($order->subtotal)</span></div>
                <div class="d-flex justify-content-between mb-1"><span>Ongkir ({{ $order->shipping_method }})</span><span>@rupiah($order->shipping_cost)</span></div>
                @if($order->discount_amount > 0)
                    <div class="d-flex justify-content-between mb-1 text-success"><span>Diskon</span><span>-@rupiah($order->discount_amount)</span></div>
                @endif
                <div class="d-flex justify-content-between border-top pt-2 fw-bold fs-6"><span>Total</span><span class="text-primary">@rupiah($order->total_amount)</span></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="fs-card p-4 mb-4">
            <h6 class="fw-bold text-ink mb-3">Kelola Status (Admin Override)</h6>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ubah Status Ke</label>
                    <select name="status" class="form-select form-select-sm" required>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Sedang Diproses (Konfirmasi Lunas)</option>
                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Dalam Pengiriman</option>
                        <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Batalkan (Kembalikan Stok)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">No. Resi (Opsional)</label>
                    <input type="text" name="tracking_number" value="{{ $order->tracking_number }}" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alasan Batal (Jika Dibatalkan)</label>
                    <input type="text" name="cancel_reason" class="form-control form-control-sm">
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100 rounded-3">Perbarui Status</button>
            </form>
        </div>

        @if($order->payment)
            <div class="fs-card p-4 small">
                <h6 class="fw-bold text-ink mb-2">Detail Pembayaran</h6>
                <div>Kode: <code>{{ $order->payment->payment_code }}</code></div>
                <div>Metode: <strong>{{ $order->payment->methodLabel() }}</strong></div>
                <div class="mt-1">Status: <span class="badge {{ $order->payment->statusBadgeClass() }}">{{ $order->payment->statusLabel() }}</span></div>
                @if($order->payment->proof_url)
                    <a href="{{ $order->payment->proof_url }}" target="_blank" class="d-block mt-2">
                        <img src="{{ $order->payment->proof_url }}" alt="Bukti Bayar" class="img-fluid rounded-3 border">
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
