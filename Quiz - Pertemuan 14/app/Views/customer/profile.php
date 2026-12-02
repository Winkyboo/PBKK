<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 36px;">
    <div class="container-shell enter-rise">
        <div class="section-head">
            <div>
                <h1 class="section-title" style="font-size: 28px;">Profil akun</h1>
                <p class="section-subtitle">Kelola informasi pribadi, kata sandi, dan riwayat aktivitas akun</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="tk-card mb-4">
                    <h2 style="font-size: 17px; margin-bottom: 16px;">Data pribadi</h2>
                    <form action="<?= base_url('customer/profile') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label">Nama lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?= esc($user['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= esc($user['email']) ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor telepon</label>
                            <input type="text" name="phone" class="form-control" value="<?= esc($user['phone']) ?>">
                        </div>
                        <button type="submit" class="btn-tk btn-tk-primary">Simpan perubahan</button>
                    </form>
                </div>

                <div class="tk-card">
                    <h2 style="font-size: 17px; margin-bottom: 16px;">Ubah kata sandi</h2>
                    <form action="<?= base_url('customer/profile/password') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label">Kata sandi saat ini</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kata sandi baru</label>
                            <input type="password" name="new_password" class="form-control" minlength="6" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi kata sandi baru</label>
                            <input type="password" name="confirm_password" class="form-control" minlength="6" required>
                        </div>
                        <button type="submit" class="btn-tk btn-tk-ink">Perbarui kata sandi</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="tk-card">
                    <h2 style="font-size: 17px; margin-bottom: 16px;">Riwayat aktivitas</h2>
                    <?php if (empty($logs)): ?>
                        <p style="font-size: 14px; color: var(--ink-secondary); margin: 0;">Belum ada catatan aktivitas.</p>
                    <?php else: ?>
                        <div class="d-flex flex-column">
                            <?php foreach ($logs as $log): ?>
                                <div style="padding: 12px 0; border-bottom: 1px solid var(--hairline);">
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <span class="mono" style="font-size: 12px; color: var(--accent-ink);"><?= esc($log['activity']) ?></span>
                                        <span class="tabular" style="font-size: 12px; color: var(--ink-muted);"><?= esc(format_date_id($log['created_at'], true)) ?></span>
                                    </div>
                                    <div style="font-size: 13px; color: var(--ink-secondary); margin-top: 4px;"><?= esc($log['description']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
