<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'TIKETIN — Online Ticket Booking') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/tiketin.css?v=3') ?>" rel="stylesheet">
</head>
<body>
    <?php
        $loggedIn = (bool) session()->get('logged_in');
        $userRole = (string) session()->get('user_role');
        $userName = (string) session()->get('user_name');
        $uriPath  = trim(uri_string(), '/');
    ?>
    <header class="site-header">
        <div class="container-shell">
            <div class="d-flex align-items-center gap-4">
                <a href="<?= base_url('/') ?>" class="brand-link">
                    <span class="brand-mark"><i class="bi bi-ticket-perforated"></i></span>
                    <span>Tiketin</span>
                </a>
                <nav class="nav-links" aria-label="Navigasi utama">
                    <a href="<?= base_url('events') ?>" class="nav-link-quiet <?= str_starts_with($uriPath, 'events') ? 'active' : '' ?>">Jelajah acara</a>
                    <?php if ($loggedIn): ?>
                        <?php if ($userRole === 'customer'): ?>
                            <a href="<?= base_url('customer/dashboard') ?>" class="nav-link-quiet <?= $uriPath === 'customer/dashboard' ? 'active' : '' ?>">Ringkasan</a>
                            <a href="<?= base_url('customer/bookings') ?>" class="nav-link-quiet <?= str_starts_with($uriPath, 'customer/bookings') ? 'active' : '' ?>">Pemesanan</a>
                            <a href="<?= base_url('customer/tickets') ?>" class="nav-link-quiet <?= str_starts_with($uriPath, 'customer/tickets') ? 'active' : '' ?>">Tiket saya</a>
                        <?php elseif ($userRole === 'ticket_officer'): ?>
                            <a href="<?= base_url('admin/checkin') ?>" class="nav-link-quiet">Pemindai QR</a>
                        <?php else: ?>
                            <a href="<?= base_url('admin/dashboard') ?>" class="nav-link-quiet">Portal pengelola</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </nav>
            </div>

            <div class="nav-actions">
                <?php if ($loggedIn): ?>
                    <a href="<?= $userRole === 'customer' ? base_url('customer/profile') : base_url('admin/settings') ?>" class="nav-link-quiet d-none d-sm-inline">
                        <?= esc($userName) ?>
                    </a>
                    <form action="<?= base_url('logout') ?>" method="post" class="m-0">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-tk btn-tk-secondary btn-tk-sm">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="nav-link-quiet">Masuk</a>
                    <a href="<?= base_url('register') ?>" class="btn-tk btn-tk-primary">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <?php if (session()->getFlashdata('success') || session()->getFlashdata('error') || session()->getFlashdata('errors')): ?>
        <div class="container-shell pt-4">
            <?php if ($msg = session()->getFlashdata('success')): ?>
                <div class="tk-alert tk-alert-success">
                    <i class="bi bi-check-circle"></i>
                    <span><?= esc($msg) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($err = session()->getFlashdata('error')): ?>
                <div class="tk-alert tk-alert-error">
                    <i class="bi bi-exclamation-circle"></i>
                    <span><?= esc($err) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($errs = session()->getFlashdata('errors')): ?>
                <div class="tk-alert tk-alert-error">
                    <i class="bi bi-exclamation-circle"></i>
                    <div>
                        <?php foreach ((array) $errs as $e): ?>
                            <div><?= esc($e) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="site-footer">
        <div class="container-shell d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="brand-link" style="font-size: 15px;">
                    <span class="brand-mark" style="width: 24px; height: 24px;"><i class="bi bi-ticket-perforated" style="font-size: 13px;"></i></span>
                    <span>Tiketin</span>
                </span>
                <span style="color: var(--ink-muted);">Sistem pemesanan dan validasi tiket elektronik berbasis CodeIgniter 4</span>
            </div>
            <div class="d-flex gap-4">
                <a href="<?= base_url('events') ?>" class="nav-link-quiet">Daftar acara</a>
                <a href="<?= base_url('login') ?>" class="nav-link-quiet">Portal pengelola</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
