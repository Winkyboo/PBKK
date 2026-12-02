<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 56px;">
    <div class="container-shell">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="tk-card enter-rise">
                    <h1 style="font-size: 24px; margin-bottom: 6px;">Atur ulang kata sandi</h1>
                    <p style="font-size: 14px; color: var(--ink-secondary); margin-bottom: 24px;">
                        Masukkan email akun Anda untuk membuat tautan pengaturan ulang kata sandi.
                    </p>
                    <form action="<?= base_url('auth/forgot-password') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email terdaftar</label>
                            <input type="email" id="email" name="email" class="form-control" required autofocus>
                        </div>
                        <button type="submit" class="btn-tk btn-tk-primary btn-tk-lg w-100">Buat tautan reset</button>
                    </form>
                    <div class="text-center mt-4" style="font-size: 13px;">
                        <a href="<?= base_url('login') ?>">Kembali ke halaman masuk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
