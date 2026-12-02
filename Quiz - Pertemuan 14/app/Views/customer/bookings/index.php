<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 36px;">
    <div class="container-shell enter-rise">
        <div class="section-head">
            <div>
                <h1 class="section-title" style="font-size: 28px;">Riwayat pemesanan</h1>
                <p class="section-subtitle">Pantau status pembayaran dan akses rincian setiap transaksi</p>
            </div>
            <a href="<?= base_url('events') ?>" class="btn-tk btn-tk-primary">Pesan acara lain</a>
        </div>

        <div class="tk-card tk-card-flush">
            <?php if (empty($bookings)): ?>
                <div class="text-center py-5">
                    <h2 style="font-size: 18px; margin-bottom: 8px;">Belum ada pemesanan</h2>
                    <p style="font-size: 14px; color: var(--ink-secondary); margin-bottom: 20px;">Temukan acara menarik dan pesan tiket Anda sekarang.</p>
                    <a href="<?= base_url('events') ?>" class="btn-tk btn-tk-primary">Jelajah acara</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="tk-table">
                        <thead>
                            <tr>
                                <th>Kode booking</th>
                                <th>Acara</th>
                                <th>Tanggal pesan</th>
                                <th class="num-col">Total tagihan</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $b): ?>
                                <tr>
                                    <td class="mono" style="font-size: 13px;"><?= esc($b['booking_code']) ?></td>
                                    <td>
                                        <div style="font-weight: 500;"><?= esc($b['event_name']) ?></div>
                                        <div style="font-size: 12px; color: var(--ink-muted);"><?= esc(format_date_id($b['event_date'])) ?> &middot; <?= esc($b['venue']) ?></div>
                                    </td>
                                    <td class="tabular" style="font-size: 13px; color: var(--ink-secondary);"><?= esc(format_date_id($b['booking_date'], true)) ?></td>
                                    <td class="num-col mono"><?= esc(format_rupiah($b['total_amount'])) ?></td>
                                    <td><span class="tk-badge <?= status_badge_class($b['status']) ?>"><?= esc($b['status']) ?></span></td>
                                    <td class="text-end">
                                        <a href="<?= base_url('customer/bookings/' . $b['booking_code']) ?>" class="btn-tk btn-tk-secondary btn-tk-sm">
                                            <?= $b['status'] === 'Pending' ? 'Bayar' : 'Detail' ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
