@extends('layouts.dashboard')

@section('title', 'Seller Dashboard — FolkShop')
@section('page_title', 'Dashboard Toko: ' . $store->name)
@section('page_subtitle', 'Ringkasan performa penjualan, pesanan masuk, dan kondisi stok toko Anda')

@section('content')
{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="fs-kpi-card d-flex justify-content-between align-items-start">
            <div>
                <div class="small text-warm-muted fw-semibold">Pendapatan Toko</div>
                <div class="fs-4 fw-bold text-ink mt-1">@rupiah($totalRevenue)</div>
                <small class="text-success"><i class="bi bi-graph-up-arrow me-1"></i>Pesanan valid</small>
            </div>
            <span class="fs-kpi-icon badge-soft-primary"><i class="bi bi-wallet2"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="fs-kpi-card d-flex justify-content-between align-items-start">
            <div>
                <div class="small text-warm-muted fw-semibold">Perlu Dikirim</div>
                <div class="fs-4 fw-bold text-ink mt-1">{{ $pendingProcessCount }}</div>
                <small class="text-warm-muted">dari {{ $totalOrdersCount }} total pesanan</small>
            </div>
            <span class="fs-kpi-icon badge-soft-warning"><i class="bi bi-box-seam"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="fs-kpi-card d-flex justify-content-between align-items-start">
            <div>
                <div class="small text-warm-muted fw-semibold">Produk Aktif</div>
                <div class="fs-4 fw-bold text-ink mt-1">{{ $activeProductsCount }}</div>
                <small class="text-warm-muted">tayang di katalog</small>
            </div>
            <span class="fs-kpi-icon badge-soft-success"><i class="bi bi-tags"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="fs-kpi-card d-flex justify-content-between align-items-start">
            <div>
                <div class="small text-warm-muted fw-semibold">Rating Toko</div>
                <div class="fs-4 fw-bold text-ink mt-1">{{ $storeRating > 0 ? number_format($storeRating, 1) . ' / 5.0' : 'Baru' }}</div>
                <small class="text-warning"><i class="bi bi-star-fill me-1"></i>{{ $store->city }}</small>
            </div>
            <span class="fs-kpi-icon badge-soft-info"><i class="bi bi-award"></i></span>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="fs-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-ink mb-0">Tren Pendapatan 7 Hari Terakhir</h6>
                <a href="{{ route('seller.reports.index') }}" class="small text-decoration-none">Lihat Laporan Lengkap</a>
            </div>
            <div style="height:260px;">
                <canvas id="sellerRevenueChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="fs-card p-4 h-100">
            <h6 class="fw-bold text-ink mb-3">Distribusi Status Pesanan</h6>
            <div style="height:260px;">
                <canvas id="sellerStatusChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Recent Orders & Low Stock Alerts --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="fs-card overflow-hidden">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-ink mb-0">Pesanan Masuk Terbaru</h6>
                <a href="{{ route('seller.orders.index') }}" class="btn btn-sm btn-warm-sand">Kelola Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-folk table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pembeli</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="fw-bold text-ink">{{ $order->order_code }}</td>
                                <td>
                                    <div>{{ $order->shipping_recipient }}</div>
                                    <small class="text-warm-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                                </td>
                                <td class="fw-bold text-primary">@rupiah($order->total_amount)</td>
                                <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('seller.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-warm-muted">Belum ada pesanan masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="fs-card overflow-hidden">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-ink mb-0"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Stok Menipis (&le; 5)</h6>
                <a href="{{ route('seller.products.create') }}" class="btn btn-sm btn-primary">+ Produk</a>
            </div>
            <div class="p-3 d-flex flex-column gap-2">
                @forelse($lowStockProducts as $prod)
                    <div class="d-flex align-items-center justify-content-between gap-2 p-2 rounded-3 bg-sand small overflow-hidden">
                        <div class="flex-grow-1 overflow-hidden" style="min-width: 0;">
                            <div class="fw-semibold text-ink text-truncate">{{ $prod->name }}</div>
                            <span class="badge badge-soft-danger">Sisa {{ $prod->stock }} unit</span>
                        </div>
                        <a href="{{ route('seller.products.edit', $prod) }}" class="btn btn-sm btn-outline-primary flex-shrink-0">Restok</a>
                    </div>
                @empty
                    <div class="text-center py-4 text-warm-muted small">
                        <i class="bi bi-check-circle-fill text-success fs-3 d-block mb-1"></i>
                        Semua stok produk Anda dalam kondisi aman!
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const revCtx = document.getElementById('sellerRevenueChart');
    if (revCtx) {
        new Chart(revCtx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($chartRevenues),
                    backgroundColor: '#0F172A',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const statusCtx = document.getElementById('sellerStatusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: @json(array_keys($statusBreakdown)),
                datasets: [{
                    data: @json(array_values($statusBreakdown)),
                    backgroundColor: ['#D97706', '#0369A1', '#0F172A', '#0D9488', '#DC2626'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } }
            }
        });
    }
});
</script>
@endpush
