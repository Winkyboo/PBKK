<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 36px;">
    <div class="container-shell enter-rise">
        <div class="section-head flex-wrap">
            <div>
                <h1 class="section-title" style="font-size: 28px;">Ringkasan akun</h1>
                <p class="section-subtitle"><?= esc((string) session()->get('user_name')) ?> &middot; <?= esc((string) session()->get('user_email')) ?></p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('events') ?>" class="btn-tk btn-tk-primary">Cari acara</a>
                <a href="<?= base_url('customer/profile') ?>" class="btn-tk btn-tk-secondary">Pengaturan profil</a>
            </div>
        </div>

        <!-- 4 Compact Tabular Stat Cards -->
        <div class="stats-grid mb-4">
            <div class="stat-card">
                <span class="stat-label">Tiket aktif</span>
                <span class="stat-figure"><?= (int) $validTickets ?></span>
                <span class="stat-meta">Siap digunakan saat check-in</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Pemesanan lunas</span>
                <span class="stat-figure"><?= (int) $paidCount ?></span>
                <span class="stat-meta">Transaksi terverifikasi</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Menunggu pembayaran</span>
                <span class="stat-figure"><?= (int) $pendingCount ?></span>
                <span class="stat-meta">Batas waktu 15 menit</span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total pembelian</span>
                <span class="stat-figure" style="font-size: 24px;"><?= esc(format_rupiah($totalSpent)) ?></span>
                <span class="stat-meta">Akumulasi transaksi lunas</span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="tk-card tk-card-flush">
                    <div class="d-flex justify-content-between align-items-center" style="padding: 20px 24px; border-bottom: 1px solid var(--hairline);">
                        <h2 style="font-size: 16px;">Pemesanan terbaru</h2>
                        <a href="<?= base_url('customer/bookings') ?>" style="font-size: 13px;">Lihat semua</a>
                    </div>
                    <?php if (empty($bookings)): ?>
                        <div style="padding: 32px 24px; color: var(--ink-secondary); font-size: 14px;">
                            Belum ada riwayat pemesanan tiket.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="tk-table">
                                <thead>
                                    <tr>
                                        <th>Kode booking</th>
                                        <th>Acara</th>
                                        <th class="num-col">Total</th>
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
                                                <div style="font-size: 12px; color: var(--ink-muted);"><?= esc(format_date_id($b['event_date'])) ?></div>
                                            </td>
                                            <td class="num-col mono"><?= esc(format_rupiah($b['total_amount'])) ?></td>
                                            <td><span class="tk-badge <?= status_badge_class($b['status']) ?>"><?= esc($b['status']) ?></span></td>
                                            <td class="text-end">
                                                <a href="<?= base_url('customer/bookings/' . $b['booking_code']) ?>" class="btn-tk btn-tk-secondary btn-tk-sm">Detail</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="tk-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 style="font-size: 16px;">E-ticket terbaru</h2>
                        <a href="<?= base_url('customer/tickets') ?>" style="font-size: 13px;">Semua tiket</a>
                    </div>
                    <?php if (empty($tickets)): ?>
                        <p style="font-size: 14px; color: var(--ink-secondary); margin: 0;">E-ticket akan muncul di sini segera setelah pembayaran terverifikasi.</p>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($tickets as $t): ?>
                                <div style="border: 1px solid var(--hairline); border-radius: 10px; padding: 14px;">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="mono" style="font-size: 12px; color: var(--accent-ink);"><?= esc($t['ticket_code']) ?></span>
                                        <span class="tk-badge <?= status_badge_class($t['status']) ?>"><?= esc($t['status']) ?></span>
                                    </div>
                                    <div style="font-size: 14px; font-weight: 500;"><?= esc($t['event_name']) ?></div>
                                    <div style="font-size: 12px; color: var(--ink-secondary); margin-top: 2px;">
                                        <?= esc($t['ticket_name']) ?> &middot; <?= esc($t['attendee_name']) ?>
                                    </div>
                                    <div class="d-flex gap-2 mt-3">
                                        <a href="<?= base_url('customer/tickets/' . $t['ticket_code']) ?>" class="btn-tk btn-tk-secondary btn-tk-sm">Lihat QR</a>
                                        <a href="<?= base_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn-tk btn-tk-ghost btn-tk-sm">Unduh PDF</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
