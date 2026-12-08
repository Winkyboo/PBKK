<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 44px;">
    <div class="container-shell enter-rise">
        <div class="section-head flex-wrap">
            <div>
                <h1 class="section-title" style="font-size: 44px;">Daftar acara</h1>
                <p class="section-subtitle">Menampilkan <?= count($events) ?> acara aktif yang tersedia untuk pemesanan</p>
            </div>

            <form action="<?= base_url('events') ?>" method="get" class="d-flex flex-wrap gap-2">
                <?php if ($activeCategory): ?>
                    <input type="hidden" name="category" value="<?= (int) $activeCategory ?>">
                <?php endif; ?>
                <input type="text" name="q" value="<?= esc($search) ?>" class="form-control" style="width: 240px;" placeholder="Cari acara atau lokasi">
                <select name="sort" class="form-select" style="width: 176px;" onchange="this.form.submit()">
                    <option value="soonest" <?= $activeSort === 'soonest' ? 'selected' : '' ?>>Jadwal terdekat</option>
                    <option value="popular" <?= $activeSort === 'popular' ? 'selected' : '' ?>>Paling diminati</option>
                    <option value="newest" <?= $activeSort === 'newest' ? 'selected' : '' ?>>Terbaru ditambahkan</option>
                </select>
                <button type="submit" class="btn-tk btn-tk-primary" style="height: 42px;">Cari</button>
            </form>
        </div>

        <div class="filter-strip mb-4">
            <a href="<?= base_url('events' . ($search ? '?q=' . urlencode($search) : '')) ?>" class="filter-tab <?= !$activeCategory ? 'active' : '' ?>">
                Semua kategori
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= base_url('events?category=' . $cat['id'] . ($search ? '&q=' . urlencode($search) : '') . '&sort=' . urlencode($activeSort)) ?>"
                   class="filter-tab <?= (int) $activeCategory === (int) $cat['id'] ? 'active' : '' ?>">
                    <?= esc($cat['category_name']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($events)): ?>
            <div class="tk-card text-center py-5">
                <h2 class="font-display" style="font-size: 28px; margin-bottom: 8px;">Acara tidak ditemukan</h2>
                <p style="font-size: 14px; color: var(--ink-secondary); margin-bottom: 20px;">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="<?= base_url('events') ?>" class="btn-tk btn-tk-secondary">Tampilkan semua acara</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($events as $ev): ?>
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
                                <h2 class="event-card-title">
                                    <a href="<?= base_url('events/' . $ev['slug']) ?>" style="color: var(--ink-primary);">
                                        <?= esc($ev['event_name']) ?>
                                    </a>
                                </h2>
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
                                    <a href="<?= base_url('events/' . $ev['slug']) ?>" class="btn-tk btn-tk-primary btn-tk-sm">Pilih tiket</a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
