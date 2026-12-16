@extends('layouts.dashboard')

@section('title', 'Laporan Penjualan Platform — Admin FolkShop')
@section('page_title', 'Laporan Penjualan Platform FolkShop')
@section('page_subtitle', 'Rekapitulasi transaksi lintas toko, performa seller, produk terlaris, dan ekspor CSV/Cetak PDF')

@section('content')
<div class="fs-card p-3 mb-4 no-print">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Filter Toko</label>
            <select name="store_id" class="form-select form-select-sm">
                <option value="">Semua Toko</option>
                @foreach($stores as $st)
                    <option value="{{ $st->id }}" {{ (string) $storeId === (string) $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(\App\Models\Order::statusOptions() as $key => $label)
                    <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Tampilkan</button>
            <a href="{{ route('admin.reports.export', request()->query()) }}" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> CSV</a>
            <button type="button" onclick="window.print()" class="btn btn-warm-sand btn-sm"><i class="bi bi-printer"></i></button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="fs-kpi-card"><div class="small text-warm-muted">GMV Periode</div><div class="fs-4 fw-bold text-primary mt-1">@rupiah($summary['gmv'])</div></div></div>
    <div class="col-6 col-xl-3"><div class="fs-kpi-card"><div class="small text-warm-muted">Omzet Selesai</div><div class="fs-4 fw-bold text-success mt-1">@rupiah($summary['completed_revenue'])</div></div></div>
    <div class="col-6 col-xl-3"><div class="fs-kpi-card"><div class="small text-warm-muted">Total Pesanan / Unit</div><div class="fs-4 fw-bold text-ink mt-1">{{ $summary['total_orders'] }} / {{ $summary['total_units'] }} pcs</div></div></div>
    <div class="col-6 col-xl-3"><div class="fs-kpi-card"><div class="small text-warm-muted">Total Diskon Voucher</div><div class="fs-4 fw-bold text-ink mt-1">@rupiah($summary['total_discount'])</div></div></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="fs-card p-3 h-100">
            <h6 class="fw-bold text-ink mb-3">Performa Per Toko</h6>
            <div class="table-responsive">
                <table class="table table-sm table-folk mb-0 small">
                    <thead><tr><th>Toko</th><th>Kota</th><th class="text-center">Order</th><th class="text-end">Omzet</th></tr></thead>
                    <tbody>
                        @forelse($storePerformance as $sp)
                            <tr>
                                <td class="fw-semibold">{{ $sp['store_name'] }}</td>
                                <td>{{ $sp['city'] }}</td>
                                <td class="text-center">{{ $sp['orders_count'] }}</td>
                                <td class="text-end fw-bold text-primary">@rupiah($sp['revenue'])</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-3 text-warm-muted">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="fs-card p-3 h-100">
            <h6 class="fw-bold text-ink mb-3">Produk Terlaris Platform</h6>
            <div class="table-responsive">
                <table class="table table-sm table-folk mb-0 small">
                    <thead><tr><th>Produk</th><th class="text-center">Qty</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse($topProducts as $tp)
                            <tr>
                                <td class="fw-semibold">{{ $tp->product_name }}</td>
                                <td class="text-center">{{ $tp->qty_sold }} pcs</td>
                                <td class="text-end fw-bold text-primary">@rupiah($tp->revenue)</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-3 text-warm-muted">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="fs-card overflow-hidden">
    <div class="p-3 border-bottom fw-bold text-ink">Rincian Transaksi ({{ $startDate }} s.d. {{ $endDate }})</div>
    <div class="table-responsive">
        <table class="table table-folk align-middle mb-0 small">
            <thead>
                <tr><th>Kode</th><th>Tanggal</th><th>Toko</th><th>Pembeli</th><th>Metode</th><th class="text-end">Total</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold">{{ $order->order_code }}</td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $order->store->name ?? '-' }}</td>
                        <td>{{ $order->shipping_recipient }}</td>
                        <td>{{ $order->payment?->methodLabel() ?? '-' }}</td>
                        <td class="text-end fw-bold">@rupiah($order->total_amount)</td>
                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-warm-muted">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
