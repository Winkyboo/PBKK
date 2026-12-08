<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- Sunlit Warm-Paper + Blue Box Cerulean Brushstroke Hero -->
<section class="hero-scene">
    <div class="container-shell">
        <div class="hero-grid enter-rise">
            <div>
                <div class="hero-eyebrow">
                    <span class="hero-eyebrow-line"></span>
                    <span>Pemesanan tiket digital Surabaya</span>
                </div>
                <h1 class="hero-title">Temukan acara <span class="accent-word">terdekat</span>, pesan kursi tanpa antre</h1>
                <p class="hero-subhead">
                    Dari seminar arsitektur, konser akustik sore hari, hingga turnamen kampus — pilih kategori kursi secara langsung dan terima e-ticket ber-QR yang siap dipindai di pintu masuk.
                </p>

                <form action="<?= base_url('events') ?>" method="get" class="hero-search-bar" role="search">
                    <span class="icon-box"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" placeholder="Cari seminar, konser, atau lokasi" aria-label="Cari acara">
                    <button type="submit" class="btn-tk btn-tk-primary">Cari acara</button>
                </form>

                <div class="hero-meta-strip">
                    <span class="hero-meta-item"><span class="hero-meta-dot"></span>Kuota kursi langsung</span>
                    <span class="hero-meta-item"><span class="hero-meta-dot"></span>E-ticket PDF &amp; QR instan</span>
                    <span class="hero-meta-item"><span class="hero-meta-dot"></span>Check-in satu kali pakai</span>
                </div>
            </div>

            <!-- Tactile Real-Photo Physical Admission Pass Moment -->
            <div>
                <?php if ($featuredEvent): ?>
                    <div class="ticket-stub ticket-stub-hero">
                        <div class="ticket-stub-banner">
                            <img src="<?= esc(event_poster_url($featuredEvent['poster'])) ?>" alt="<?= esc($featuredEvent['event_name']) ?>">
                            <span class="ticket-stub-date-tag"><?= esc(format_date_id($featuredEvent['event_date'])) ?></span>
                        </div>

                        <div class="ticket-stub-top">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="ticket-serial">ETK-2612-0101</span>
                                <span class="tk-badge badge-tone-positive"><span class="status-dot"></span>Tersedia</span>
                            </div>
                            <h2 class="font-display" style="font-size: 28px; line-height: 1.12; margin-bottom: 10px;">
                                <a href="<?= base_url('events/' . $featuredEvent['slug']) ?>" style="color: var(--ink-primary);">
                                    <?= esc($featuredEvent['event_name']) ?>
                                </a>
                            </h2>
                            <div class="d-flex flex-wrap gap-3" style="font-size: 13px; color: var(--ink-secondary);">
                                <span class="d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-clock" style="color: var(--ink-muted);"></i>
                                    <span class="tabular"><?= esc(substr($featuredEvent['start_time'], 0, 5)) ?> WIB</span>
                                </span>
                                <span class="d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-geo-alt" style="color: var(--ink-muted);"></i>
                                    <span><?= esc($featuredEvent['venue']) ?></span>
                                </span>
                            </div>
                        </div>

                        <div class="ticket-stub-divider"></div>

                        <div class="ticket-stub-bottom">
                            <div>
                                <div style="font-size: 12px; color: var(--ink-muted);">Mulai dari</div>
                                <div class="mono" style="font-size: 22px; font-weight: 500; color: var(--ink-primary);">
                                    <?= esc(format_rupiah($featuredEvent['min_price'] ?? 0)) ?>
                                </div>
                                <div style="font-size: 12px; color: var(--ink-secondary); margin-top: 2px;" class="tabular">
                                    <?= (int) ($featuredEvent['total_available'] ?? 0) ?> kursi tersisa
                                </div>
                                <a href="<?= base_url('events/' . $featuredEvent['slug']) ?>" class="btn-tk btn-tk-ink btn-tk-sm mt-3">
                                    Pesan tiket
                                </a>
                            </div>
                            <div class="qr-frame" title="Pratinjau QR e-ticket TIKETIN">
                                <img src="<?= $sampleQr ?>" alt="Pratinjau QR code e-ticket">
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Asymmetric Editorial Feature Section: 1 Wide Lead + 2 Compact Stacked Cards -->
<?php if (!empty($popularEvents)): ?>
<section class="page-section">
    <div class="container-shell">
        <div class="section-head flex-wrap">
            <div>
                <h2 class="section-title">Pilihan pekan ini</h2>
                <p class="section-subtitle">Acara dengan minat tertinggi berdasarkan pemesanan terverifikasi</p>
            </div>
            <div class="filter-strip">
                <a href="<?= base_url('events') ?>" class="filter-tab active">Semua</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= base_url('events?category=' . $cat['id']) ?>" class="filter-tab">
                        <?= esc($cat['category_name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php
            $leadEvent   = $popularEvents[0];
            $sideEvents  = array_slice($popularEvents, 1, 2);
            $leadQuota   = max(1, (int) $leadEvent['total_sold'] + (int) $leadEvent['total_available']);
            $leadSoldPct = min(100, round(((int) $leadEvent['total_sold'] / $leadQuota) * 100));
        ?>
        <div class="editorial-grid">
            <!-- Wide Lead Card -->
            <article class="feature-lead-card">
                <a href="<?= base_url('events/' . $leadEvent['slug']) ?>" class="feature-lead-media">
                    <img src="<?= esc(event_poster_url($leadEvent['poster'])) ?>" alt="<?= esc($leadEvent['event_name']) ?>">
                    <span class="event-date-stamp"><?= esc(format_date_id($leadEvent['event_date'])) ?></span>
                </a>
                <div class="feature-lead-body">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <span class="tk-badge badge-tone-accent"><?= esc($leadEvent['category_name']) ?></span>
                        <span class="mono" style="font-size: 12px; color: var(--ink-muted); white-space: nowrap;"><?= (int) $leadEvent['total_available'] ?> tersisa</span>
                    </div>
                    <h3 class="font-display" style="font-size: 32px; line-height: 1.12; margin-bottom: 12px;">
                        <a href="<?= base_url('events/' . $leadEvent['slug']) ?>" style="color: var(--ink-primary);">
                            <?= esc($leadEvent['event_name']) ?>
                        </a>
                    </h3>
                    <p style="font-size: 14px; color: var(--ink-secondary); line-height: 1.6; margin-bottom: 20px;">
                        <?= esc(mb_strimwidth((string) $leadEvent['description'], 0, 145, '...')) ?>
                    </p>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between" style="font-size: 12px; color: var(--ink-muted); margin-bottom: 6px;">
                            <span>Keterisian kursi</span>
                            <span class="mono"><?= $leadSoldPct ?>% terjual</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: <?= $leadSoldPct ?>%;"></div>
                        </div>
                    </div>

                    <div class="mt-auto pt-3" style="border-top: 1px dashed var(--hairline-strong);">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <div style="font-size: 11px; color: var(--ink-muted);">Mulai dari</div>
                                <div class="mono" style="font-size: 18px; font-weight: 500;"><?= esc(format_rupiah($leadEvent['min_price'])) ?></div>
                            </div>
                            <a href="<?= base_url('events/' . $leadEvent['slug']) ?>" class="btn-tk btn-tk-primary btn-tk-sm">Pilih kursi</a>
                        </div>
                    </div>
                </div>
            </article>

            <!-- 2 Compact Horizontal Cards -->
            <div class="feature-stack">
                <?php foreach ($sideEvents as $ev): ?>
                    <article class="compact-event-card">
                        <a href="<?= base_url('events/' . $ev['slug']) ?>" class="compact-event-media">
                            <img src="<?= esc(event_poster_url($ev['poster'])) ?>" alt="<?= esc($ev['event_name']) ?>">
                        </a>
                        <div class="compact-event-body">
                            <div>
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                    <span class="tk-badge badge-tone-neutral"><?= esc($ev['category_name']) ?></span>
                                    <span class="mono" style="font-size: 11px; color: var(--ink-muted); white-space: nowrap;"><?= esc(format_date_id($ev['event_date'])) ?></span>
                                </div>
                                <h3 style="font-size: 16px; line-height: 1.3; margin-top: 6px;">
                                    <a href="<?= base_url('events/' . $ev['slug']) ?>" style="color: var(--ink-primary);">
                                        <?= esc($ev['event_name']) ?>
                                    </a>
                                </h3>
                                <div style="font-size: 12px; color: var(--ink-secondary); margin-top: 4px;">
                                    <?= esc($ev['venue']) ?>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pt-2" style="border-top: 1px dashed var(--hairline);">
                                <span class="mono" style="font-size: 14px; font-weight: 500;"><?= esc(format_rupiah($ev['min_price'])) ?></span>
                                <a href="<?= base_url('events/' . $ev['slug']) ?>" style="font-size: 13px; font-weight: 500;">Detail acara &rarr;</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Upcoming Schedule Directory -->
<section class="page-section pt-0">
    <div class="container-shell">
        <div class="section-head">
            <div>
                <h2 class="section-title">Jadwal terdekat</h2>
                <p class="section-subtitle">Seluruh acara terverifikasi yang sedang membuka penjualan tiket</p>
            </div>
            <a href="<?= base_url('events') ?>" class="btn-tk btn-tk-secondary btn-tk-sm">Jelajah semua</a>
        </div>

        <div class="row g-4">
            <?php foreach ($upcomingEvents as $ev): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="event-card">
                        <a href="<?= base_url('events/' . $ev['slug']) ?>" class="event-card-media">
                            <img src="<?= esc(event_poster_url($ev['poster'])) ?>" alt="<?= esc($ev['event_name']) ?>">
                            <span class="event-date-stamp"><?= esc(format_date_id($ev['event_date'])) ?></span>
                        </a>
                        <div class="event-card-body">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="tk-badge badge-tone-accent"><?= esc($ev['category_name']) ?></span>
                                <span class="mono" style="font-size: 12px; color: var(--ink-muted); white-space: nowrap; flex-shrink: 0;"><?= (int) $ev['total_available'] ?> tersisa</span>
                            </div>
                            <h3 class="event-card-title">
                                <a href="<?= base_url('events/' . $ev['slug']) ?>" style="color: var(--ink-primary);">
                                    <?= esc($ev['event_name']) ?>
                                </a>
                            </h3>
                            <div class="event-card-meta">
                                <div class="event-card-meta-row">
                                    <span class="icon-box"><i class="bi bi-clock"></i></span>
                                    <span class="tabular"><?= esc(substr($ev['start_time'], 0, 5)) ?> - <?= esc(substr($ev['end_time'], 0, 5)) ?> WIB</span>
                                </div>
                                <div class="event-card-meta-row">
                                    <span class="icon-box"><i class="bi bi-geo-alt"></i></span>
                                    <span><?= esc($ev['venue']) ?></span>
                                </div>
                            </div>
                            <div class="event-card-footer">
                                <div>
                                    <div style="font-size: 11px; color: var(--ink-muted);">Mulai dari</div>
                                    <div class="mono" style="font-size: 16px; font-weight: 500;"><?= esc(format_rupiah($ev['min_price'])) ?></div>
                                </div>
                                <a href="<?= base_url('events/' . $ev['slug']) ?>" class="btn-tk btn-tk-secondary btn-tk-sm">Lihat tiket</a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Editorial Workflow Band -->
<section class="page-section pt-0">
    <div class="container-shell">
        <div class="workflow-band">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="font-display" style="font-size: 32px; color: var(--accent-ink); line-height: 1; margin-bottom: 10px;">01</div>
                    <h3 style="font-size: 16px; margin-bottom: 6px;">Reservasi kuota atomik</h3>
                    <p style="font-size: 14px; color: var(--ink-secondary); margin: 0;">
                        Stok kursi dikunci selama 15 menit saat Anda menyelesaikan pembayaran sehingga tidak terjadi pemesanan ganda.
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="font-display" style="font-size: 32px; color: var(--accent-ink); line-height: 1; margin-bottom: 10px;">02</div>
                    <h3 style="font-size: 16px; margin-bottom: 6px;">E-ticket dan PDF instan</h3>
                    <p style="font-size: 14px; color: var(--ink-secondary); margin: 0;">
                        Begitu pembayaran terverifikasi melalui callback bertanda tangan, sistem menerbitkan tiket PDF lengkap dengan QR unik.
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="font-display" style="font-size: 32px; color: var(--accent-ink); line-height: 1; margin-bottom: 10px;">03</div>
                    <h3 style="font-size: 16px; margin-bottom: 6px;">Validasi QR satu kali pakai</h3>
                    <p style="font-size: 14px; color: var(--ink-secondary); margin: 0;">
                        Petugas memindai QR Code di pintu masuk dan sistem otomatis menolak tiket yang sudah pernah digunakan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
