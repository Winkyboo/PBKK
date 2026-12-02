<?= $this->extend('layouts/admin') ?>

<?= $this->section('topbar_actions') ?>
    <?php if ($event): ?>
        <a href="<?= base_url('admin/events') ?>" class="btn-tk btn-tk-secondary btn-tk-sm">Kembali ke acara</a>
    <?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="row g-4">
    <!-- Add Ticket Category Form -->
    <div class="col-lg-4">
        <div class="tk-card">
            <h2 style="font-size: 16px; margin-bottom: 16px;">Tambah kategori tiket</h2>
            <form action="<?= base_url('admin/tickets') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Acara</label>
                    <select name="event_id" class="form-select" required>
                        <?php foreach ($events as $ev): ?>
                            <option value="<?= (int) $ev['id'] ?>" <?= $event && (int) $event['id'] === (int) $ev['id'] ? 'selected' : '' ?>>
                                <?= esc($ev['event_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama kategori</label>
                    <input type="text" name="ticket_name" class="form-control" placeholder="Early Bird / Regular / VIP" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control tabular" min="0" step="1000" value="100000" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Kuota</label>
                        <input type="number" name="quota" class="form-control tabular" min="1" value="50" required>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label">Maks per order</label>
                        <input type="number" name="max_per_order" class="form-control tabular" min="1" value="4" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mulai penjualan</label>
                    <input type="datetime-local" name="sale_start" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Akhir penjualan</label>
                    <input type="datetime-local" name="sale_end" class="form-control">
                </div>
                <button type="submit" class="btn-tk btn-tk-primary w-100">Simpan kategori</button>
            </form>
        </div>
    </div>

    <!-- Ticket Categories Table -->
    <div class="col-lg-8">
        <div class="tk-card tk-card-flush">
            <div style="padding: 18px 20px; border-bottom: 1px solid var(--hairline);">
                <h2 style="font-size: 16px;">Daftar kategori tiket dan ketersediaan stok</h2>
            </div>
            <div class="table-responsive">
                <table class="tk-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="num-col">Harga</th>
                            <th class="num-col">Kuota</th>
                            <th class="num-col">Reservasi</th>
                            <th class="num-col">Terjual</th>
                            <th class="num-col">Tersedia</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($tickets)): ?>
                            <tr><td colspan="8" style="color: var(--ink-muted);">Belum ada kategori tiket.</td></tr>
                        <?php else: ?>
                            <?php foreach ($tickets as $tc): ?>
                                <?php $avail = max(0, (int) $tc['quota'] - (int) $tc['reserved_qty'] - (int) $tc['sold_qty']); ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 500;"><?= esc($tc['ticket_name']) ?></div>
                                        <?php if (!empty($tc['event_name'])): ?>
                                            <div style="font-size: 12px; color: var(--ink-muted);"><?= esc($tc['event_name']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="num-col mono"><?= esc(format_rupiah($tc['price'])) ?></td>
                                    <td class="num-col mono"><?= (int) $tc['quota'] ?></td>
                                    <td class="num-col mono"><?= (int) $tc['reserved_qty'] ?></td>
                                    <td class="num-col mono"><?= (int) $tc['sold_qty'] ?></td>
                                    <td class="num-col mono" style="font-weight: 500; color: <?= $avail > 0 ? 'var(--positive)' : 'var(--negative)' ?>;"><?= $avail ?></td>
                                    <td><span class="tk-badge <?= status_badge_class($tc['status']) ?>"><?= esc(ucfirst($tc['status'])) ?></span></td>
                                    <td class="text-end">
                                        <form action="<?= base_url('admin/tickets/' . $tc['id'] . '/delete') ?>" method="post" class="m-0" onsubmit="return confirm('Hapus kategori tiket ini?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-tk btn-tk-danger btn-tk-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
