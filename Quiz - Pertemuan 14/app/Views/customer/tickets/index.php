<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 40px;">
    <div class="container-shell enter-rise">
        <div class="section-head">
            <div>
                <h1 class="section-title" style="font-size: 42px;">Tiket saya</h1>
                <p class="section-subtitle">Tunjukkan QR Code pada petugas saat check-in di lokasi acara</p>
            </div>
            <a href="<?= base_url('events') ?>" class="btn-tk btn-tk-primary">Jelajah acara</a>
        </div>

        <?php if (empty($tickets)): ?>
            <div class="tk-card text-center py-5">
                <h2 class="font-display" style="font-size: 28px; margin-bottom: 8px;">Belum ada e-ticket aktif</h2>
                <p style="font-size: 14px; color: var(--ink-secondary); margin-bottom: 20px;">E-ticket otomatis diterbitkan setelah transaksi pembayaran Anda diverifikasi.</p>
                <a href="<?= base_url('events') ?>" class="btn-tk btn-tk-primary">Cari acara</a>
            </div>
        <?php else: ?>
            <div class="d-flex flex-column gap-4">
                <?php foreach ($tickets as $t): ?>
                    <article class="boarding-pass">
                        <div class="boarding-pass-photo">
                            <img src="<?= esc(event_poster_url($t['poster'] ?? null)) ?>" alt="<?= esc($t['event_name']) ?>">
                        </div>

                        <div class="boarding-pass-main">
                            <div>
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                    <span class="ticket-serial"><?= esc($t['ticket_code']) ?></span>
                                    <span class="tk-badge <?= status_badge_class($t['status']) ?>"><span class="status-dot"></span><?= esc($t['status']) ?></span>
                                </div>
                                <h2 class="font-display" style="font-size: 28px; line-height: 1.12; margin-bottom: 12px;">
                                    <?= esc($t['event_name']) ?>
                                </h2>
                                <div class="row g-2" style="font-size: 13px;">
                                    <div class="col-sm-4">
                                        <div style="font-size: 11px; color: var(--ink-muted);">Peserta</div>
                                        <div style="font-weight: 500;"><?= esc($t['attendee_name']) ?></div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div style="font-size: 11px; color: var(--ink-muted);">Kategori</div>
                                        <div style="font-weight: 500;"><?= esc($t['ticket_name']) ?></div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div style="font-size: 11px; color: var(--ink-muted);">Jadwal</div>
                                        <div class="tabular"><?= esc(format_date_id($t['event_date'])) ?>, <?= esc(substr($t['start_time'], 0, 5)) ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2" style="border-top: 1px solid var(--hairline); font-size: 12px; color: var(--ink-secondary);">
                                <span><i class="bi bi-geo-alt me-1"></i><?= esc($t['venue']) ?></span>
                                <span class="mono" style="color: var(--ink-muted);">Booking <?= esc($t['booking_code']) ?></span>
                            </div>
                        </div>

                        <div class="boarding-pass-tear"></div>

                        <div class="boarding-pass-stub">
                            <div class="qr-frame" style="width: 96px; height: 96px;">
                                <img src="<?= $t['qr_data_uri'] ?>" alt="QR Code <?= esc($t['ticket_code']) ?>">
                            </div>
                            <div class="d-flex flex-column gap-2 w-100">
                                <a href="<?= base_url('customer/tickets/' . $t['ticket_code']) ?>" class="btn-tk btn-tk-ink btn-tk-sm w-100">Perbesar QR</a>
                                <a href="<?= base_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn-tk btn-tk-secondary btn-tk-sm w-100">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                    <span>Unduh PDF</span>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
