<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 56px;">
    <div class="container-shell">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="tk-card enter-rise">
                    <h1 style="font-size: 24px; margin-bottom: 6px;">Buat kata sandi baru</h1>
                    <p style="font-size: 14px; color: var(--ink-secondary); margin-bottom: 24px;">
                        Akun: <span class="mono"><?= esc($email) ?></span>
                    </p>
                    <form action="<?= base_url('auth/reset-password/' . $token) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="password" class="form-label">Kata sandi baru</label>
                            <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirm" class="form-label">Konfirmasi kata sandi baru</label>
                            <input type="password" id="password_confirm" name="password_confirm" class="form-control" minlength="6" required>
                        </div>
                        <button type="submit" class="btn-tk btn-tk-primary btn-tk-lg w-100">Simpan kata sandi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
