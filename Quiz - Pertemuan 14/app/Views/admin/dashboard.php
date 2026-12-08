<?= $this->extend('layouts/admin') ?>

<?= $this->section('topbar_actions') ?>
    <a href="<?= base_url('admin/events/create') ?>" class="btn-tk btn-tk-primary btn-tk-sm">
        <i class="bi bi-plus"></i>
        <span>Tambah acara</span>
    </a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- 4 Compact Tabular Stat Cards (Numbers + Comparison Only) -->
<div class="stats-grid mb-4">
    <div class="stat-card">
        <span class="stat-label">Total pendapatan</span>
        <span class="stat-figure" style="font-size: 24px; color: var(--accent-ink);"><?= esc(format_rupiah($metrics['total_revenue'])) ?></span>
        <span class="stat-meta tabular"><?= (int) $metrics['paid_tx'] ?> dari <?= (int) $metrics['total_tx'] ?> transaksi lunas</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Tiket terjual</span>
        <span class="stat-figure"><?= number_format((int) $metrics['total_sold'], 0, ',', '.') ?></span>
        <span class="stat-meta tabular">Tersisa <?= number_format((int) $metrics['total_available'], 0, ',', '.') ?> dari <?= number_format((int) $metrics['total_quota'], 0, ',', '.') ?> kuota</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Acara aktif</span>
        <span class="stat-figure"><?= (int) $metrics['total_events'] ?></span>
        <span class="stat-meta"><?= $role === 'event_organizer' ? 'Acara yang Anda kelola' : 'Seluruh acara terdaftar' ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Rekap check-in</span>
        <span class="stat-figure"><?= (int) $metrics['total_checked_in'] ?> <span style="font-size: 16px; color: var(--ink-muted);">/ <?= (int) $metrics['total_issued'] ?></span></span>
        <span class="stat-meta tabular">
            <?php $rate = $metrics['total_issued'] > 0 ? round(($metrics['total_checked_in'] / $metrics['total_issued']) * 100) : 0; ?>
            Tingkat kehadiran <?= $rate ?>%
        </span>
    </div>
</div>

<!-- Asymmetric Data Grid: 2/3 Main Chart + 1/3 Ranked Popular Events List -->
<div class="dashboard-data-grid mb-4">
    <div class="tk-card">
        <div class="d-flex justify-content-between align-items-baseline mb-3">
            <div>
                <h2 style="font-size: 16px;">Tren pendapatan 7 hari terakhir</h2>
                <div style="font-size: 12px; color: var(--ink-muted); margin-top: 2px;">Transaksi lunas terverifikasi per hari (IDR)</div>
            </div>
            <a href="<?= base_url('admin/reports') ?>" style="font-size: 13px;">Buka laporan</a>
        </div>
        <div style="height: 296px; position: relative;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <div class="tk-card">
        <div class="d-flex justify-content-between align-items-baseline mb-3">
            <h2 style="font-size: 16px;">Acara terpopuler</h2>
            <a href="<?= base_url('admin/events') ?>" style="font-size: 13px;">Semua</a>
        </div>
        <?php if (empty($metrics['top_events'])): ?>
            <p style="font-size: 13px; color: var(--ink-muted); margin: 0;">Belum ada data acara.</p>
        <?php else: ?>
            <?php foreach ($metrics['top_events'] as $ev): ?>
                <?php $pct = ((int) $ev['quota'] > 0) ? min(100, round(((int) $ev['sold_qty'] / (int) $ev['quota']) * 100)) : 0; ?>
                <div class="ranked-row">
                    <div class="d-flex justify-content-between align-items-baseline gap-2 mb-1">
                        <span style="font-size: 13px; font-weight: 500; color: var(--ink-primary);"><?= esc($ev['event_name']) ?></span>
                        <span class="mono" style="font-size: 12px; color: var(--ink-secondary); white-space: nowrap;"><?= (int) $ev['sold_qty'] ?> / <?= (int) $ev['quota'] ?></span>
                    </div>
                    <div class="progress-track mb-1">
                        <div class="progress-fill" style="width: <?= $pct ?>%;"></div>
                    </div>
                    <div class="d-flex justify-content-between" style="font-size: 11px; color: var(--ink-muted);">
                        <span><?= esc(format_date_id($ev['event_date'])) ?></span>
                        <span class="mono"><?= esc(format_rupiah($ev['revenue'])) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Recent Transactions Table -->
<div class="tk-card tk-card-flush">
    <div class="d-flex justify-content-between align-items-center" style="padding: 18px 20px; border-bottom: 1px solid var(--hairline);">
        <h2 style="font-size: 16px;">Transaksi terbaru</h2>
        <a href="<?= base_url('admin/bookings') ?>" style="font-size: 13px;">Lihat semua pemesanan</a>
    </div>
    <div class="table-responsive">
        <table class="tk-table">
            <thead>
                <tr>
                    <th>Kode booking</th>
                    <th>Pelanggan</th>
                    <th>Acara</th>
                    <th>Waktu</th>
                    <th class="num-col">Nominal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($metrics['recent_bookings'])): ?>
                    <tr><td colspan="6" style="color: var(--ink-muted);">Belum ada transaksi tercatat.</td></tr>
                <?php else: ?>
                    <?php foreach ($metrics['recent_bookings'] as $rb): ?>
                        <tr>
                            <td class="mono" style="font-size: 13px;"><?= esc($rb['booking_code']) ?></td>
                            <td><?= esc($rb['customer_name']) ?></td>
                            <td><?= esc($rb['event_name']) ?></td>
                            <td class="tabular" style="font-size: 13px; color: var(--ink-secondary);"><?= esc(format_date_id($rb['booking_date'], true)) ?></td>
                            <td class="num-col mono"><?= esc(format_rupiah($rb['total_amount'])) ?></td>
                            <td><span class="tk-badge <?= status_badge_class($rb['status']) ?>"><?= esc($rb['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
    const ctx = document.getElementById('revenueChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($metrics['chart_labels']) ?>,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: <?= json_encode($metrics['chart_revenues']) ?>,
                borderColor: '#167ce0',
                backgroundColor: 'rgba(42, 157, 244, 0.12)',
                borderWidth: 2.2,
                pointRadius: 3.5,
                pointHoverRadius: 5.5,
                pointBackgroundColor: '#167ce0',
                tension: 0.32,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#132238',
                    padding: 10,
                    callbacks: {
                        label: (c) => 'Rp' + Math.round(c.parsed.y).toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#66778f', font: { family: 'JetBrains Mono', size: 11 } }
                },
                y: {
                    beginAtZero: true,
                    suggestedMax: 100000,
                    grid: { color: 'rgba(21, 32, 49, 0.06)' },
                    ticks: {
                        color: '#66778f',
                        font: { family: 'JetBrains Mono', size: 11 },
                        callback: (v) => 'Rp' + (v >= 1000 ? Math.round(v / 1000) + 'k' : Math.round(v))
                    }
                }
            }
        }
    });
})();
</script>
<?= $this->endSection() ?>
