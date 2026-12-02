<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <!-- Add User Form -->
    <div class="col-lg-4">
        <div class="tk-card">
            <h2 style="font-size: 16px; margin-bottom: 16px;">Tambah pengguna baru</h2>
            <form action="<?= base_url('admin/users') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Nama lengkap</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor telepon</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Role akses</label>
                    <select name="role_id" class="form-select" required>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= (int) $r['id'] ?>"><?= esc(role_label($r['role_name'])) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kata sandi awal</label>
                    <input type="password" name="password" class="form-control" minlength="6" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn-tk btn-tk-primary w-100">Simpan pengguna</button>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="col-lg-8">
        <div class="tk-card tk-card-flush">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2" style="padding: 16px 20px; border-bottom: 1px solid var(--hairline);">
                <h2 style="font-size: 16px;">Daftar pengguna sistem</h2>
                <form action="<?= base_url('admin/users') ?>" method="get" class="d-flex gap-2">
                    <select name="role_id" class="form-select form-select-sm" style="width: 160px;" onchange="this.form.submit()">
                        <option value="">Semua role</option>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= (int) $r['id'] ?>" <?= (int) $activeRole === (int) $r['id'] ? 'selected' : '' ?>>
                                <?= esc(role_label($r['role_name'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            <div class="table-responsive" style="padding: 12px;">
                <table class="tk-table js-datatable">
                    <thead>
                        <tr>
                            <th>Nama &amp; email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 500;"><?= esc($u['name']) ?></div>
                                    <div style="font-size: 12px; color: var(--ink-muted);"><?= esc($u['email']) ?></div>
                                </td>
                                <td><span class="tk-badge badge-tone-accent"><?= esc(role_label($u['role_name'])) ?></span></td>
                                <td><span class="tk-badge <?= status_badge_class($u['status']) ?>"><?= esc(ucfirst($u['status'])) ?></span></td>
                                <td class="text-end">
                                    <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                                        <div class="d-inline-flex gap-1">
                                            <form action="<?= base_url('admin/users/' . $u['id'] . '/toggle') ?>" method="post" class="m-0">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn-tk btn-tk-secondary btn-tk-sm">
                                                    <?= $u['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                                </button>
                                            </form>
                                            <form action="<?= base_url('admin/users/' . $u['id'] . '/delete') ?>" method="post" class="m-0" onsubmit="return confirm('Hapus pengguna ini?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn-tk btn-tk-danger btn-tk-sm">Hapus</button>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        <span style="font-size: 12px; color: var(--ink-muted);">Akun aktif</span>
                                    <?php endif; ?>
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
