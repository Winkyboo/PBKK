<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 48px;">
    <div class="container-shell">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="tk-card enter-rise">
                    <h1 class="font-display" style="font-size: 36px; line-height: 1.1; margin-bottom: 8px;">Masuk ke akun Tiketin</h1>
                    <p style="font-size: 14px; color: var(--ink-secondary); margin-bottom: 24px;">
                        Gunakan email terdaftar untuk memesan tiket atau mengelola acara.
                    </p>

                    <form action="<?= base_url('auth/login') ?>" method="post" id="loginForm">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required autofocus>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label for="password" class="form-label">Kata sandi</label>
                                <a href="<?= base_url('forgot-password') ?>" style="font-size: 12px;">Lupa kata sandi?</a>
                            </div>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn-tk btn-tk-primary btn-tk-lg w-100 mt-2">Masuk</button>
                    </form>

                    <div class="text-center mt-4" style="font-size: 13px; color: var(--ink-secondary);">
                        Belum memiliki akun? <a href="<?= base_url('register') ?>" style="font-weight: 500;">Daftar sekarang</a>
                    </div>

                    <hr style="border-color: var(--hairline); margin: 24px 0 16px;">

                    <div>
                        <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 10px;">Akun demo berdasarkan role PRD (sandi: <span class="mono">tiketin123</span>)</div>
                        <div class="d-grid gap-2" style="grid-template-columns: repeat(2, 1fr);">
                            <button type="button" class="btn-tk btn-tk-secondary btn-tk-sm" onclick="fillDemo('admin@tiketin.id')">Super Admin</button>
                            <button type="button" class="btn-tk btn-tk-secondary btn-tk-sm" onclick="fillDemo('organizer@tiketin.id')">Event Organizer</button>
                            <button type="button" class="btn-tk btn-tk-secondary btn-tk-sm" onclick="fillDemo('officer@tiketin.id')">Ticket Officer</button>
                            <button type="button" class="btn-tk btn-tk-secondary btn-tk-sm" onclick="fillDemo('customer@tiketin.id')">Customer</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function fillDemo(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'tiketin123';
}
</script>

<?= $this->endSection() ?>
