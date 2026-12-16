@extends('layouts.dashboard')

@section('title', 'Semua Pesanan — Admin FolkShop')
@section('page_title', 'Kelola Semua Pesanan')
@section('page_subtitle', 'Pantau seluruh transaksi pesanan dari semua toko di FolkShop')

@section('content')
<div class="fs-card p-3 mb-4">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari kode pesanan atau penerima...">
        </div>
        <div class="col-6 col-md-3">
            <select name="store_id" class="form-select form-select-sm">
                <option value="">Semua Toko</option>
                @foreach($stores as $st)
                    <option value="{{ $st->id }}" {{ (string) request('store_id') === (string) $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(\App\Models\Order::statusOptions() as $key => $label)
                    <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
        </div>
    </form>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-folk table-hover align-middle mb-0 small">
            <thead>
                <tr><th>Kode Pesanan</th><th>Toko</th><th>Pembeli</th><th>Total</th><th>Pembayaran</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <div class="fw-bold text-ink">{{ $order->order_code }}</div>
                            <small class="text-warm-muted">{{ $order->created_at->format('d M Y H:i') }}</small>
                        </td>
                        <td>{{ $order->store->name ?? '-' }}</td>
                        <td>{{ $order->shipping_recipient }}</td>
                        <td class="fw-bold text-primary">@rupiah($order->total_amount)</td>
                        <td>
                            @if($order->payment)
                                <span class="badge {{ $order->payment->statusBadgeClass() }}">{{ $order->payment->statusLabel() }}</span>
                            @endif
                        </td>
                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-warm-muted">Tidak ada pesanan ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
