<?= $this->extend('layouts/admin') ?>

<?= $this->section('topbar_actions') ?>
    <a href="<?= base_url('admin/events') ?>" class="btn-tk btn-tk-secondary btn-tk-sm">Kembali</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-9">
        <div class="tk-card">
            <h2 style="font-size: 18px; margin-bottom: 20px;"><?= $event ? 'Perbarui informasi acara' : 'Buat acara baru' ?></h2>
            <form action="<?= $event ? base_url('admin/events/' . $event['id'] . '/update') : base_url('admin/events') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Nama acara</label>
                        <input type="text" name="event_name" class="form-control" value="<?= esc(old('event_name', $event['event_name'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kategori acara</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int) $cat['id'] ?>" <?= (int) old('category_id', $event['category_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>>
                                    <?= esc($cat['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Deskripsi acara</label>
                        <textarea name="description" class="form-control" rows="4"><?= esc(old('description', $event['description'] ?? '')) ?></textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal acara</label>
                        <input type="date" name="event_date" class="form-control" value="<?= esc(old('event_date', $event['event_date'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Waktu mulai</label>
                        <input type="time" name="start_time" class="form-control" value="<?= esc(old('start_time', isset($event['start_time']) ? substr($event['start_time'], 0, 5) : '09:00')) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Waktu selesai</label>
                        <input type="time" name="end_time" class="form-control" value="<?= esc(old('end_time', isset($event['end_time']) ? substr($event['end_time'], 0, 5) : '16:00')) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama lokasi (Venue)</label>
                        <input type="text" name="venue" class="form-control" value="<?= esc(old('venue', $event['venue'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status publikasi</label>
                        <select name="status" class="form-select" required>
                            <?php $st = old('status', $event['status'] ?? 'published'); ?>
                            <option value="draft" <?= $st === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= $st === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="archived" <?= $st === 'archived' ? 'selected' : '' ?>>Archived</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat lengkap</label>
                        <input type="text" name="address" class="form-control" value="<?= esc(old('address', $event['address'] ?? '')) ?>" required>
                    </div>

                    <?php if (session()->get('user_role') === 'super_admin'): ?>
                        <div class="col-md-6">
                            <label class="form-label">Penyelenggara (Event Organizer)</label>
                            <select name="organizer_id" class="form-select">
                                <?php foreach ($organizers as $org): ?>
                                    <option value="<?= (int) $org['id'] ?>" <?= (int) old('organizer_id', $event['organizer_id'] ?? session()->get('user_id')) === (int) $org['id'] ? 'selected' : '' ?>>
                                        <?= esc($org['name']) ?> (<?= esc($org['email']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <div class="col-md-6">
                        <label class="form-label">Poster acara (JPG/PNG/WebP, maks 3MB)</label>
                        <input type="file" name="poster" class="form-control" accept="image/jpeg,image/png,image/webp">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Tugaskan petugas check-in (Ticket Officer)</label>
                        <div class="d-flex flex-wrap gap-3">
                            <?php foreach ($officers as $off): ?>
                                <label class="d-inline-flex align-items-center gap-2" style="font-size: 13px; cursor: pointer;">
                                    <input type="checkbox" name="officer_ids[]" value="<?= (int) $off['id'] ?>" <?= in_array((int) $off['id'], $assignedOfficers, true) ? 'checked' : '' ?>>
                                    <span><?= esc($off['name']) ?> (<?= esc($off['email']) ?>)</span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn-tk btn-tk-primary"><?= $event ? 'Simpan perubahan' : 'Simpan dan atur tiket' ?></button>
                    <a href="<?= base_url('admin/events') ?>" class="btn-tk btn-tk-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
