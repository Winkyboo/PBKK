<?= $this->extend('layouts/admin') ?>

<?= $this->section('topbar_actions') ?>
    <a href="<?= base_url('admin/events/create') ?>" class="btn-tk btn-tk-primary btn-tk-sm">
        <i class="bi bi-plus"></i>
        <span>Tambah acara</span>
    </a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="tk-card tk-card-flush">
    <div class="table-responsive" style="padding: 16px;">
        <table class="tk-table js-datatable">
            <thead>
                <tr>
                    <th>Acara</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="num-col">Terjual / Kuota</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $ev): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= esc(event_poster_url($ev['poster'])) ?>" alt="" style="width: 52px; height: 36px; object-fit: cover; border-radius: 6px; border: 1px solid var(--hairline);">
                                <div>
                                    <div style="font-weight: 500;"><?= esc($ev['event_name']) ?></div>
                                    <div style="font-size: 12px; color: var(--ink-muted);"><?= esc($ev['venue']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= esc($ev['category_name']) ?></td>
                        <td class="tabular" style="font-size: 13px;"><?= esc(format_date_id($ev['event_date'])) ?></td>
                        <td><span class="tk-badge <?= status_badge_class($ev['status']) ?>"><?= esc(ucfirst($ev['status'])) ?></span></td>
                        <td class="num-col mono"><?= (int) $ev['total_sold'] ?> / <?= (int) $ev['total_quota'] ?></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= base_url('admin/events/' . $ev['id'] . '/tickets') ?>" class="btn-tk btn-tk-secondary btn-tk-sm" title="Kelola tiket">Tiket</a>
                                <a href="<?= base_url('admin/events/' . $ev['id'] . '/edit') ?>" class="btn-tk btn-tk-secondary btn-tk-sm">Ubah</a>
                                <form action="<?= base_url('admin/events/' . $ev['id'] . '/delete') ?>" method="post" class="m-0" onsubmit="return confirm('Hapus acara ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-tk btn-tk-danger btn-tk-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
