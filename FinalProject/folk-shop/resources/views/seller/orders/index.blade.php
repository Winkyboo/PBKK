@extends('layouts.dashboard')

@section('title', 'Pesanan Masuk — Seller Center')
@section('page_title', 'Pesanan Masuk Toko')
@section('page_subtitle', 'Proses pesanan pembeli, input nomor resi pengiriman, dan pantau penyelesaian transaksi')

@section('content')
<div class="fs-card p-3 mb-4">
    <form action="{{ route('seller.orders.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari kode pesanan, nama penerima, atau no. resi...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status Pesanan</option>
                @foreach(\App\Models\Order::statusOptions() as $key => $label)
                    <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
            <a href="{{ route('seller.orders.index') }}" class="btn btn-warm-sand btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-folk table-hover align-middle mb-0 small">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pembeli &amp; Kota</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <div class="fw-bold text-ink">{{ $order->order_code }}</div>
                            <small class="text-warm-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $order->shipping_recipient }}</div>
                            <small class="text-warm-muted">{{ $order->shipping_city }}</small>
                        </td>
                        <td>{{ $order->items->sum('quantity') }} pcs</td>
                        <td class="fw-bold text-primary">@rupiah($order->total_amount)</td>
                        <td>
                            @if($order->payment)
                                <span class="badge {{ $order->payment->statusBadgeClass() }}">{{ $order->payment->statusLabel() }}</span>
                                <div class="text-warm-muted" style="font-size:0.72rem;">{{ $order->payment->methodLabel() }}</div>
                            @endif
                        </td>
                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('seller.orders.show', $order) }}" class="btn btn-sm btn-primary rounded-2">Proses / Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-5 text-warm-muted">Belum ada pesanan yang sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
