<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 48px;">
    <div class="container-shell">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="tk-card enter-rise">
                    <h1 style="font-size: 24px; margin-bottom: 6px;">Buat akun pelanggan</h1>
                    <p style="font-size: 14px; color: var(--ink-secondary); margin-bottom: 24px;">
                        Daftar untuk memesan tiket acara dan menyimpan e-ticket Anda.
                    </p>

                    <form action="<?= base_url('auth/register') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama lengkap</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name')) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor telepon</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="<?= esc(old('phone')) ?>" placeholder="0812xxxxxxxx">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="password" class="form-label">Kata sandi</label>
                                <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                            </div>
                            <div class="col-sm-6">
                                <label for="password_confirm" class="form-label">Ulangi kata sandi</label>
                                <input type="password" id="password_confirm" name="password_confirm" class="form-control" minlength="6" required>
                            </div>
                        </div>
                        <button type="submit" class="btn-tk btn-tk-primary btn-tk-lg w-100 mt-2">Buat akun</button>
                    </form>

                    <div class="text-center mt-4" style="font-size: 13px; color: var(--ink-secondary);">
                        Sudah memiliki akun? <a href="<?= base_url('login') ?>" style="font-weight: 500;">Masuk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
