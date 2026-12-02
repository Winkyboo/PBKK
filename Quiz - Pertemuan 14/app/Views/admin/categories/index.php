<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="tk-card">
            <h2 style="font-size: 16px; margin-bottom: 16px;">Tambah kategori acara</h2>
            <form action="<?= base_url('admin/categories') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Nama kategori</label>
                    <input type="text" name="category_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn-tk btn-tk-primary w-100">Simpan kategori</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="tk-card tk-card-flush">
            <div style="padding: 18px 20px; border-bottom: 1px solid var(--hairline);">
                <h2 style="font-size: 16px;">Kategori acara</h2>
            </div>
            <div class="table-responsive">
                <table class="tk-table">
                    <thead>
                        <tr>
                            <th>Nama kategori</th>
                            <th>Deskripsi</th>
                            <th class="num-col">Jumlah acara</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $c): ?>
                            <tr>
                                <td style="font-weight: 500;"><?= esc($c['category_name']) ?></td>
                                <td style="font-size: 13px; color: var(--ink-secondary);"><?= esc($c['description']) ?></td>
                                <td class="num-col mono"><?= (int) $c['event_count'] ?></td>
                                <td class="text-end">
                                    <form action="<?= base_url('admin/categories/' . $c['id'] . '/delete') ?>" method="post" class="m-0" onsubmit="return confirm('Hapus kategori ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-tk btn-tk-danger btn-tk-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
