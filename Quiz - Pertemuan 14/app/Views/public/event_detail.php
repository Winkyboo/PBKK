<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 32px;">
    <div class="container-shell">
        <div class="mb-4">
            <a href="<?= base_url('events') ?>" class="nav-link-quiet d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke daftar acara</span>
            </a>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="tk-card tk-card-flush mb-4">
                    <div style="aspect-ratio: 16 / 9; background: var(--bg-raised); overflow: hidden;">
                        <img src="<?= esc(event_poster_url($event['poster'])) ?>" alt="Poster <?= esc($event['event_name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="padding: 24px;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="tk-badge badge-tone-accent"><?= esc($event['category_name']) ?></span>
                            <span style="font-size: 13px; color: var(--ink-muted);">Penyelenggara: <?= esc($event['organizer_name']) ?></span>
                        </div>
                        <h1 class="font-display" style="font-size: 40px; line-height: 1.08; margin-bottom: 16px;"><?= esc($event['event_name']) ?></h1>
                        <p style="font-size: 15px; color: var(--ink-secondary); line-height: 1.65; margin: 0;">
                            <?= nl2br(esc($event['description'])) ?>
                        </p>
                    </div>
                </div>

                <div class="tk-card">
                    <h2 style="font-size: 17px; margin-bottom: 16px;">Jadwal dan lokasi</h2>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Tanggal acara</div>
                            <div class="d-flex align-items-center gap-2" style="font-size: 14px; font-weight: 500;">
                                <span class="icon-box"><i class="bi bi-calendar3"></i></span>
                                <span class="tabular"><?= esc(format_date_id($event['event_date'])) ?></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Waktu pelaksanaan</div>
                            <div class="d-flex align-items-center gap-2" style="font-size: 14px; font-weight: 500;">
                                <span class="icon-box"><i class="bi bi-clock"></i></span>
                                <span class="tabular"><?= esc(substr($event['start_time'], 0, 5)) ?> - <?= esc(substr($event['end_time'], 0, 5)) ?> WIB</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 4px;">Tempat dan alamat</div>
                            <div class="d-flex align-items-start gap-2" style="font-size: 14px;">
                                <span class="icon-box"><i class="bi bi-geo-alt"></i></span>
                                <div>
                                    <div style="font-weight: 500;"><?= esc($event['venue']) ?></div>
                                    <div style="color: var(--ink-secondary); font-size: 13px;"><?= esc($event['address']) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Perforated Ticket Tier Selector -->
            <div class="col-lg-5">
                <div class="ticket-stub">
                    <div class="ticket-stub-top">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h2 style="font-size: 18px;">Pilih kategori tiket</h2>
                            <span class="ticket-serial">Kuota langsung</span>
                        </div>

                        <?php if (empty($tickets)): ?>
                            <p style="font-size: 14px; color: var(--ink-secondary); margin: 0;">Belum ada kategori tiket aktif untuk acara ini.</p>
                        <?php else: ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($tickets as $tc): ?>
                                    <?php $avail = (int) $tc['available_qty']; ?>
                                    <div style="border: 1px solid var(--hairline-strong); border-radius: 10px; padding: 16px; background: <?= $avail > 0 ? '#ffffff' : '#f8fafc' ?>;">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                            <div>
                                                <div style="font-size: 15px; font-weight: 500; color: var(--ink-primary);"><?= esc($tc['ticket_name']) ?></div>
                                                <div style="font-size: 12px; color: var(--ink-muted);">Maksimal <?= (int) $tc['max_per_order'] ?> tiket per transaksi</div>
                                            </div>
                                            <div class="mono" style="font-size: 16px; font-weight: 500; color: var(--ink-primary);">
                                                <?= esc(format_rupiah($tc['price'])) ?>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <?php if ($avail > 0): ?>
                                                <span class="tk-badge badge-tone-positive tabular">Sisa <?= $avail ?> dari <?= (int) $tc['quota'] ?></span>
                                                <a href="<?= base_url('customer/bookings/create/' . $event['slug'] . '?ticket_id=' . $tc['id']) ?>" class="btn-tk btn-tk-primary btn-tk-sm">
                                                    Pesan sekarang
                                                </a>
                                            <?php else: ?>
                                                <span class="tk-badge badge-tone-negative">Kuota habis</span>
                                                <button type="button" class="btn-tk btn-tk-secondary btn-tk-sm" disabled>Habis</button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="ticket-stub-divider"></div>

                    <div class="ticket-stub-bottom" style="display: block;">
                        <div style="font-size: 12px; color: var(--ink-muted); line-height: 1.55;">
                            Biaya layanan Rp5.000 per transaksi. Reservasi stok berlaku 15 menit setelah pemesanan dibuat.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
