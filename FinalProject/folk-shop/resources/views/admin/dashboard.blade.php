@extends('layouts.dashboard')

@section('title', 'Admin Dashboard — FolkShop')
@section('page_title', 'Dashboard Administrator FolkShop')
@section('page_subtitle', 'Pantau kinerja platform, transaksi lintas toko, verifikasi pembayaran, dan pertumbuhan pengguna')

@section('content')
{{-- Platform KPIs --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="fs-kpi-card d-flex justify-content-between align-items-start">
            <div>
                <div class="small text-warm-muted fw-semibold">Total GMV Platform</div>
                <div class="fs-4 fw-bold text-primary mt-1">@rupiah($totalGmv)</div>
                <small class="text-success"><i class="bi bi-graph-up-arrow me-1"></i>Transaksi valid</small>
            </div>
            <span class="fs-kpi-icon badge-soft-primary"><i class="bi bi-cash-stack"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="fs-kpi-card d-flex justify-content-between align-items-start">
            <div>
                <div class="small text-warm-muted fw-semibold">Total Pesanan</div>
                <div class="fs-4 fw-bold text-ink mt-1">{{ $totalOrders }}</div>
                <small class="text-warm-muted">Lintas semua toko</small>
            </div>
            <span class="fs-kpi-icon badge-soft-info"><i class="bi bi-receipt-cutoff"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="fs-kpi-card d-flex justify-content-between align-items-start">
            <div>
                <div class="small text-warm-muted fw-semibold">Toko &amp; Produk Aktif</div>
                <div class="fs-4 fw-bold text-ink mt-1">{{ $activeStores }} <span class="fs-6 text-warm-muted fw-normal">/ {{ $activeProducts }} prod</span></div>
                <small class="text-warm-muted">Siap dibeli</small>
            </div>
            <span class="fs-kpi-icon badge-soft-success"><i class="bi bi-shop"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="fs-kpi-card d-flex justify-content-between align-items-start">
            <div>
                <div class="small text-warm-muted fw-semibold">Pengguna Terdaftar</div>
                <div class="fs-4 fw-bold text-ink mt-1">{{ $totalUsers }}</div>
                <small class="text-warm-muted">Admin, Seller &amp; Customer</small>
            </div>
            <span class="fs-kpi-icon badge-soft-warning"><i class="bi bi-people-fill"></i></span>
        </div>
    </div>
</div>

{{-- Charts --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="fs-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-ink mb-0">Tren GMV Platform (7 Hari Terakhir)</h6>
                <a href="{{ route('admin.reports.index') }}" class="small text-decoration-none">Buka Laporan</a>
            </div>
            <div style="height:260px;">
                <canvas id="adminGmvChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="fs-card p-4 h-100">
            <h6 class="fw-bold text-ink mb-3">Distribusi Produk per Kategori</h6>
            <div style="height:260px;">
                <canvas id="adminCategoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Pending Verifications & Recent Orders --}}
<div class="row g-4">
    <div class="col-lg-5">
        <div class="fs-card overflow-hidden h-100">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-ink mb-0"><i class="bi bi-clock-history text-warning me-1"></i>Menunggu Verifikasi Bayar</h6>
                <a href="{{ route('admin.payments.index', ['status' => 'waiting_verification']) }}" class="btn btn-sm btn-warm-sand">Semua</a>
            </div>
            <div class="p-3 d-flex flex-column gap-2">
                @forelse($pendingPayments as $pay)
                    <div class="p-3 rounded-3 bg-sand small">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong>{{ $pay->order->order_code }}</strong>
                            <span class="fw-bold text-primary">@rupiah($pay->amount)</span>
                        </div>
                        <div class="text-warm-muted mb-2">{{ $pay->order->user->name ?? '-' }} &middot; {{ $pay->methodLabel() }}</div>
                        <div class="d-flex gap-2">
                            <form action="{{ route('admin.payments.approve', $pay) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                            </form>
                            <a href="{{ route('admin.payments.index') }}" class="btn btn-warm-sand btn-sm">Lihat Bukti</a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-warm-muted small">
                        <i class="bi bi-check-circle-fill text-success fs-3 d-block mb-1"></i>
                        Tidak ada pembayaran yang menunggu verifikasi.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="fs-card overflow-hidden h-100">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-ink mb-0">Pesanan Platform Terbaru</h6>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-warm-sand">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-folk table-hover align-middle mb-0 small">
                    <thead><tr><th>Kode</th><th>Toko</th><th>Pembeli</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="fw-bold text-decoration-none">{{ $order->order_code }}</a></td>
                                <td>{{ $order->store->name ?? '-' }}</td>
                                <td>{{ $order->shipping_recipient }}</td>
                                <td class="fw-bold text-primary">@rupiah($order->total_amount)</td>
                                <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-warm-muted">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const gmvCtx = document.getElementById('adminGmvChart');
    if (gmvCtx) {
        new Chart(gmvCtx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'GMV Harian (Rp)',
                    data: @json($chartRevenues),
                    borderColor: '#0F172A',
                    backgroundColor: 'rgba(15, 23, 42, 0.08)',
                    fill: true,
                    tension: 0.3,
                    borderWidth: 2,
                    pointRadius: 3,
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

    const catCtx = document.getElementById('adminCategoryChart');
    if (catCtx) {
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: @json($categoryStats->pluck('name')),
                datasets: [{
                    data: @json($categoryStats->pluck('products_count')),
                    backgroundColor: ['#0F172A', '#0D9488', '#D97706', '#52525B', '#1E293B', '#0369A1', '#A1A1AA', '#DC2626'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } }
            }
        });
    }
});
</script>
@endpush
