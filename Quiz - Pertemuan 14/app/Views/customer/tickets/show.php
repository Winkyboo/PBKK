<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 32px;">
    <div class="container-shell enter-rise">
        <div class="mb-4">
            <a href="<?= base_url('customer/tickets') ?>" class="nav-link-quiet d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke daftar tiket</span>
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="ticket-stub">
                    <div class="ticket-stub-top" style="padding: 28px;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="ticket-serial"><?= esc($ticket['ticket_code']) ?></span>
                            <span class="tk-badge <?= status_badge_class($ticket['status']) ?>"><span class="status-dot"></span><?= esc($ticket['status']) ?></span>
                        </div>
                        <h1 style="font-size: 26px; margin-bottom: 16px;"><?= esc($ticket['event_name']) ?></h1>

                        <div class="row g-3" style="font-size: 14px;">
                            <div class="col-sm-6">
                                <div style="font-size: 12px; color: var(--ink-muted);">Nama peserta</div>
                                <div style="font-weight: 500;"><?= esc($ticket['attendee_name']) ?></div>
                                <div style="font-size: 12px; color: var(--ink-secondary);"><?= esc($ticket['attendee_email']) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div style="font-size: 12px; color: var(--ink-muted);">Kategori tiket &amp; booking</div>
                                <div style="font-weight: 500;"><?= esc($ticket['ticket_name']) ?></div>
                                <div class="mono" style="font-size: 12px; color: var(--ink-secondary);"><?= esc($ticket['booking_code']) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div style="font-size: 12px; color: var(--ink-muted);">Tanggal &amp; waktu</div>
                                <div class="tabular" style="font-weight: 500;"><?= esc(format_date_id($ticket['event_date'])) ?></div>
                                <div class="tabular" style="font-size: 13px; color: var(--ink-secondary);"><?= esc(substr($ticket['start_time'], 0, 5)) ?> - <?= esc(substr($ticket['end_time'], 0, 5)) ?> WIB</div>
                            </div>
                            <div class="col-sm-6">
                                <div style="font-size: 12px; color: var(--ink-muted);">Lokasi</div>
                                <div style="font-weight: 500;"><?= esc($ticket['venue']) ?></div>
                                <div style="font-size: 12px; color: var(--ink-secondary);"><?= esc($ticket['address']) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="ticket-stub-divider"></div>

                    <div class="ticket-stub-bottom flex-column flex-sm-row align-items-center" style="padding: 28px;">
                        <div>
                            <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Token QR unik</div>
                            <div class="mono" style="font-size: 12px; color: var(--ink-secondary); word-break: break-all; max-width: 320px; margin-bottom: 16px;">
                                <?= esc($ticket['qr_token']) ?>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="<?= base_url('customer/tickets/' . $ticket['ticket_code'] . '/pdf') ?>" class="btn-tk btn-tk-primary">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                    <span>Unduh e-ticket PDF</span>
                                </a>
                                <button type="button" class="btn-tk btn-tk-secondary" onclick="window.print()">Cetak</button>
                            </div>
                        </div>
                        <div class="qr-frame" style="width: 176px; height: 176px; padding: 10px;">
                            <img src="<?= $qrDataUri ?>" alt="QR Code <?= esc($ticket['ticket_code']) ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
