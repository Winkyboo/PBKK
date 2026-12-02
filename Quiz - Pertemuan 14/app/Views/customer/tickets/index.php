<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 36px;">
    <div class="container-shell enter-rise">
        <div class="section-head">
            <div>
                <h1 class="section-title" style="font-size: 28px;">Tiket saya</h1>
                <p class="section-subtitle">Tunjukkan QR Code pada petugas saat check-in di lokasi acara</p>
            </div>
            <a href="<?= base_url('events') ?>" class="btn-tk btn-tk-primary">Jelajah acara</a>
        </div>

        <?php if (empty($tickets)): ?>
            <div class="tk-card text-center py-5">
                <h2 style="font-size: 18px; margin-bottom: 8px;">Belum ada e-ticket aktif</h2>
                <p style="font-size: 14px; color: var(--ink-secondary); margin-bottom: 20px;">E-ticket otomatis diterbitkan setelah transaksi pembayaran Anda diverifikasi.</p>
                <a href="<?= base_url('events') ?>" class="btn-tk btn-tk-primary">Cari acara</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($tickets as $t): ?>
                    <div class="col-lg-6">
                        <div class="ticket-stub">
                            <div class="ticket-stub-top">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                    <span class="ticket-serial"><?= esc($t['ticket_code']) ?></span>
                                    <span class="tk-badge <?= status_badge_class($t['status']) ?>"><span class="status-dot"></span><?= esc($t['status']) ?></span>
                                </div>
                                <h2 style="font-size: 19px; line-height: 1.3; margin-bottom: 12px;"><?= esc($t['event_name']) ?></h2>
                                <div class="row g-2" style="font-size: 13px;">
                                    <div class="col-6">
                                        <div style="font-size: 11px; color: var(--ink-muted);">Peserta</div>
                                        <div style="font-weight: 500;"><?= esc($t['attendee_name']) ?></div>
                                    </div>
                                    <div class="col-6">
                                        <div style="font-size: 11px; color: var(--ink-muted);">Kategori</div>
                                        <div style="font-weight: 500;"><?= esc($t['ticket_name']) ?></div>
                                    </div>
                                    <div class="col-6">
                                        <div style="font-size: 11px; color: var(--ink-muted);">Jadwal</div>
                                        <div class="tabular"><?= esc(format_date_id($t['event_date'])) ?>, <?= esc(substr($t['start_time'], 0, 5)) ?> WIB</div>
                                    </div>
                                    <div class="col-6">
                                        <div style="font-size: 11px; color: var(--ink-muted);">Lokasi</div>
                                        <div><?= esc($t['venue']) ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="ticket-stub-divider"></div>

                            <div class="ticket-stub-bottom">
                                <div>
                                    <div style="font-size: 12px; color: var(--ink-muted);">Kode booking</div>
                                    <div class="mono" style="font-size: 13px; margin-bottom: 12px;"><?= esc($t['booking_code']) ?></div>
                                    <div class="d-flex gap-2">
                                        <a href="<?= base_url('customer/tickets/' . $t['ticket_code']) ?>" class="btn-tk btn-tk-primary btn-tk-sm">Perbesar QR</a>
                                        <a href="<?= base_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn-tk btn-tk-secondary btn-tk-sm">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                            <span>Unduh PDF</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="qr-frame">
                                    <img src="<?= $t['qr_data_uri'] ?>" alt="QR Code <?= esc($t['ticket_code']) ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
