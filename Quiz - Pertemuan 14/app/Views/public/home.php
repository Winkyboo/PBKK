<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<!-- Blue Box Sunlit Paper & Cerulean Watercolor Hero Scene -->
<section class="hero-scene">
    <div class="container-shell">
        <div class="hero-grid enter-rise">
            <div>
                <h1 class="hero-title">Pesan tiket acara kampus, konser, dan seminar tanpa antre</h1>
                <p class="hero-subhead">
                    Cari jadwal terbaru, pilih kuota kursi secara langsung, bayar dengan verifikasi otomatis, dan terima e-ticket ber-QR yang siap dipindai di pintu masuk.
                </p>

                <form action="<?= base_url('events') ?>" method="get" class="hero-search-bar" role="search">
                    <span class="icon-box ms-2 my-auto"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" placeholder="Cari seminar, konser, atau lokasi" aria-label="Cari acara">
                    <button type="submit" class="btn-tk btn-tk-primary">Cari acara</button>
                </form>

                <div class="hero-actions">
                    <a href="<?= base_url('events') ?>" class="btn-tk btn-tk-ink btn-tk-lg">Jelajah semua acara</a>
                    <a href="<?= base_url('login') ?>" class="btn-tk btn-tk-secondary btn-tk-lg">Kelola acara Anda</a>
                </div>
            </div>

            <!-- Live Product Moment: Tactile Perforated E-Ticket Stub -->
            <div>
                <?php if ($featuredEvent): ?>
                    <div class="ticket-stub">
                        <div class="ticket-stub-top">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                <span class="ticket-serial">ETK-2612-0101</span>
                                <span class="tk-badge badge-tone-positive"><span class="status-dot"></span>Tersedia</span>
                            </div>
                            <h2 style="font-size: 20px; line-height: 1.3; margin-bottom: 12px;">
                                <a href="<?= base_url('events/' . $featuredEvent['slug']) ?>" style="color: var(--ink-primary);">
                                    <?= esc($featuredEvent['event_name']) ?>
                                </a>
                            </h2>
                            <div class="d-flex flex-column gap-2" style="font-size: 13px; color: var(--ink-secondary);">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="icon-box"><i class="bi bi-calendar3"></i></span>
                                    <span class="tabular"><?= esc(format_date_id($featuredEvent['event_date'])) ?> &middot; <?= esc(substr($featuredEvent['start_time'], 0, 5)) ?> WIB</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="icon-box"><i class="bi bi-geo-alt"></i></span>
                                    <span><?= esc($featuredEvent['venue']) ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="ticket-stub-divider"></div>

                        <div class="ticket-stub-bottom">
                            <div>
                                <div style="font-size: 12px; color: var(--ink-muted);">Mulai dari</div>
                                <div class="mono" style="font-size: 22px; font-weight: 500; color: var(--ink-primary);">
                                    <?= esc(format_rupiah($featuredEvent['min_price'] ?? 0)) ?>
                                </div>
                                <div style="font-size: 12px; color: var(--ink-secondary); margin-top: 4px;" class="tabular">
                                    <?= (int) ($featuredEvent['total_available'] ?? 0) ?> kursi tersisa
                                </div>
                                <a href="<?= base_url('events/' . $featuredEvent['slug']) ?>" class="btn-tk btn-tk-primary btn-tk-sm mt-3">
                                    Lihat tiket
                                </a>
                            </div>
                            <div class="qr-frame" title="Contoh QR e-ticket TIKETIN">
                                <img src="<?= $sampleQr ?>" alt="Pratinjau QR code e-ticket">
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Category Filter Bar + Popular Events -->
<section class="page-section">
    <div class="container-shell">
        <div class="section-head flex-wrap">
            <div>
                <h2 class="section-title">Acara paling diminati</h2>
                <p class="section-subtitle">Dipilih berdasarkan jumlah tiket terjual pada pekan ini</p>
            </div>
            <div class="filter-strip">
                <a href="<?= base_url('events') ?>" class="filter-tab active">Semua kategori</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= base_url('events?category=' . $cat['id']) ?>" class="filter-tab">
                        <?= esc($cat['category_name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($popularEvents as $ev): ?>
                <div class="col-md-4">
                    <article class="event-card">
                        <a href="<?= base_url('events/' . $ev['slug']) ?>" class="event-card-media">
                            <img src="<?= esc(event_poster_url($ev['poster'])) ?>" alt="Poster <?= esc($ev['event_name']) ?>">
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
                                    <span class="icon-box"><i class="bi bi-calendar3"></i></span>
                                    <span class="tabular"><?= esc(format_date_id($ev['event_date'])) ?>, <?= esc(substr($ev['start_time'], 0, 5)) ?> WIB</span>
                                </div>
                                <div class="event-card-meta-row">
                                    <span class="icon-box"><i class="bi bi-geo-alt"></i></span>
                                    <span><?= esc($ev['venue']) ?></span>
                                </div>
                            </div>
                            <div class="event-card-footer">
                                <div>
                                    <div style="font-size: 12px; color: var(--ink-muted);">Mulai dari</div>
                                    <div class="mono" style="font-size: 16px; font-weight: 500;"><?= esc(format_rupiah($ev['min_price'])) ?></div>
                                </div>
                                <a href="<?= base_url('events/' . $ev['slug']) ?>" class="btn-tk btn-tk-secondary btn-tk-sm">Pesan tiket</a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Upcoming Schedule Directory -->
<section class="page-section pt-0">
    <div class="container-shell">
        <div class="section-head">
            <div>
                <h2 class="section-title">Jadwal terdekat</h2>
                <p class="section-subtitle">Seluruh acara terverifikasi yang sedang membuka penjualan tiket</p>
            </div>
            <a href="<?= base_url('events') ?>" class="btn-tk btn-tk-secondary btn-tk-sm">Lihat semua</a>
        </div>

        <div class="row g-4">
            <?php foreach ($upcomingEvents as $ev): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="event-card">
                        <a href="<?= base_url('events/' . $ev['slug']) ?>" class="event-card-media">
                            <img src="<?= esc(event_poster_url($ev['poster'])) ?>" alt="Poster <?= esc($ev['event_name']) ?>">
                        </a>
                        <div class="event-card-body">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="tk-badge badge-tone-neutral"><?= esc($ev['category_name']) ?></span>
                                <span class="mono" style="font-size: 12px; color: var(--ink-muted);"><?= esc(format_date_id($ev['event_date'])) ?></span>
                            </div>
                            <h3 class="event-card-title">
                                <a href="<?= base_url('events/' . $ev['slug']) ?>" style="color: var(--ink-primary);">
                                    <?= esc($ev['event_name']) ?>
                                </a>
                            </h3>
                            <div class="event-card-meta">
                                <div class="event-card-meta-row">
                                    <span class="icon-box"><i class="bi bi-geo-alt"></i></span>
                                    <span><?= esc($ev['venue']) ?></span>
                                </div>
                            </div>
                            <div class="event-card-footer">
                                <div class="mono" style="font-size: 15px; font-weight: 500;"><?= esc(format_rupiah($ev['min_price'])) ?></div>
                                <a href="<?= base_url('events/' . $ev['slug']) ?>" class="nav-link-quiet" style="color: var(--accent-ink); font-weight: 500;">Detail acara</a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Quiet Workflow Strip (How TIKETIN Works) -->
<section class="page-section pt-0">
    <div class="container-shell">
        <div class="tk-card">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="mono" style="font-size: 12px; color: var(--accent-ink); margin-bottom: 8px;">01</div>
                    <h3 style="font-size: 16px; margin-bottom: 6px;">Reservasi kuota otomatis</h3>
                    <p style="font-size: 14px; color: var(--ink-secondary); margin: 0;">
                        Stok kursi dikunci selama 15 menit saat Anda menyelesaikan pembayaran sehingga terhindar dari pemesanan ganda.
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="mono" style="font-size: 12px; color: var(--accent-ink); margin-bottom: 8px;">02</div>
                    <h3 style="font-size: 16px; margin-bottom: 6px;">E-ticket dan PDF instan</h3>
                    <p style="font-size: 14px; color: var(--ink-secondary); margin: 0;">
                        Segera setelah pembayaran terverifikasi, sistem menerbitkan kode tiket dan QR acak yang dapat diunduh dalam format PDF.
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="mono" style="font-size: 12px; color: var(--accent-ink); margin-bottom: 8px;">03</div>
                    <h3 style="font-size: 16px; margin-bottom: 6px;">Validasi QR satu kali pakai</h3>
                    <p style="font-size: 14px; color: var(--ink-secondary); margin: 0;">
                        Petugas memindai QR Code saat check-in dan sistem menolak tiket yang telah digunakan untuk mencegah duplikasi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
