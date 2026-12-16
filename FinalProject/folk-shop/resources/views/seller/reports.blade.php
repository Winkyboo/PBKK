@extends('layouts.dashboard')

@section('title', 'Laporan Penjualan Toko — Seller Center')
@section('page_title', 'Laporan Penjualan Toko')
@section('page_subtitle', 'Analisis omzet, produk terlaris, dan ekspor laporan CSV atau Cetak PDF')

@section('content')
<div class="fs-card p-3 mb-4 no-print">
    <form action="{{ route('seller.reports.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Status Pesanan</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach(\App\Models\Order::statusOptions() as $key => $label)
                    <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Tampilkan</button>
            <a href="{{ route('seller.reports.export', request()->query()) }}" class="btn btn-success btn-sm" title="Ekspor CSV">
                <i class="bi bi-file-earmark-spreadsheet"></i> CSV
            </a>
            <button type="button" onclick="window.print()" class="btn btn-warm-sand btn-sm" title="Cetak / PDF">
                <i class="bi bi-printer"></i>
            </button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3"><div class="fs-kpi-card"><div class="small text-warm-muted">Total Pesanan</div><div class="fs-4 fw-bold text-ink mt-1">{{ $summary['total_orders'] }}</div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="fs-kpi-card"><div class="small text-warm-muted">Omzet Valid</div><div class="fs-4 fw-bold text-primary mt-1">@rupiah($summary['total_revenue'])</div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="fs-kpi-card"><div class="small text-warm-muted">Pendapatan Selesai</div><div class="fs-4 fw-bold text-success mt-1">@rupiah($summary['completed_revenue'])</div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="fs-kpi-card"><div class="small text-warm-muted">Total Unit Terjual</div><div class="fs-4 fw-bold text-ink mt-1">{{ $summary['total_units'] ?? $summary['total_items'] }} pcs</div></div></div>
</div>

@if($topProducts->isNotEmpty())
    <div class="fs-card p-3 mb-4">
        <h6 class="fw-bold text-ink mb-3">Produk Terlaris Periode Ini</h6>
        <div class="table-responsive">
            <table class="table table-sm table-folk mb-0 small">
                <thead><tr><th>Nama Produk</th><th class="text-center">Terjual</th><th class="text-end">Total Pendapatan</th></tr></thead>
                <tbody>
                    @foreach($topProducts as $tp)
                        <tr>
                            <td class="fw-semibold">{{ $tp->product_name }}</td>
                            <td class="text-center">{{ $tp->qty_sold }} pcs</td>
                            <td class="text-end fw-bold text-primary">@rupiah($tp->revenue)</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="fs-card overflow-hidden">
    <div class="p-3 border-bottom fw-bold text-ink">Rincian Transaksi ({{ $startDate }} s.d. {{ $endDate }})</div>
    <div class="table-responsive">
        <table class="table table-folk align-middle mb-0 small">
            <thead>
                <tr><th>Kode</th><th>Tanggal</th><th>Pembeli</th><th>Kota</th><th class="text-end">Total</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold">{{ $order->order_code }}</td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $order->shipping_recipient }}</td>
                        <td>{{ $order->shipping_city }}</td>
                        <td class="text-end fw-bold">@rupiah($order->total_amount)</td>
                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-warm-muted">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
