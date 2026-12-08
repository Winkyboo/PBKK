<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Portal Pengelola — TIKETIN') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/tiketin.css?v=3') ?>" rel="stylesheet">
</head>
<body>
    <?php
        $role    = (string) session()->get('user_role');
        $name    = (string) session()->get('user_name');
        $uriPath = trim(uri_string(), '/');
        $isAdmin = ($role === 'super_admin');
        $isOrg   = ($role === 'event_organizer');
    ?>
    <div class="app-shell">
        <aside class="app-sidebar" id="appSidebar">
            <div class="sidebar-brand">
                <a href="<?= base_url('/') ?>" class="brand-link">
                    <span class="brand-mark"><i class="bi bi-ticket-perforated"></i></span>
                    <span>Tiketin</span>
                </a>
                <span class="tk-badge badge-tone-accent"><?= esc(role_label($role)) ?></span>
            </div>

            <?php if ($isAdmin || $isOrg): ?>
                <div class="sidebar-section-label">Ringkasan</div>
                <nav class="sidebar-nav">
                    <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-link <?= $uriPath === 'admin/dashboard' ? 'active' : '' ?>">
                        <span class="icon-box"><i class="bi bi-grid"></i></span>
                        <span>Dashboard</span>
                    </a>
                    <a href="<?= base_url('admin/reports') ?>" class="sidebar-link <?= str_starts_with($uriPath, 'admin/reports') ? 'active' : '' ?>">
                        <span class="icon-box"><i class="bi bi-bar-chart-line"></i></span>
                        <span>Laporan</span>
                    </a>
                </nav>

                <div class="sidebar-section-label">Acara dan tiket</div>
                <nav class="sidebar-nav">
                    <a href="<?= base_url('admin/events') ?>" class="sidebar-link <?= str_starts_with($uriPath, 'admin/events') ? 'active' : '' ?>">
                        <span class="icon-box"><i class="bi bi-calendar-event"></i></span>
                        <span>Data acara</span>
                    </a>
                    <a href="<?= base_url('admin/tickets') ?>" class="sidebar-link <?= $uriPath === 'admin/tickets' ? 'active' : '' ?>">
                        <span class="icon-box"><i class="bi bi-tags"></i></span>
                        <span>Kategori tiket</span>
                    </a>
                    <?php if ($isAdmin): ?>
                        <a href="<?= base_url('admin/categories') ?>" class="sidebar-link <?= str_starts_with($uriPath, 'admin/categories') ? 'active' : '' ?>">
                            <span class="icon-box"><i class="bi bi-folder2"></i></span>
                            <span>Kategori acara</span>
                        </a>
                    <?php endif; ?>
                </nav>

                <div class="sidebar-section-label">Transaksi</div>
                <nav class="sidebar-nav">
                    <a href="<?= base_url('admin/bookings') ?>" class="sidebar-link <?= str_starts_with($uriPath, 'admin/bookings') ? 'active' : '' ?>">
                        <span class="icon-box"><i class="bi bi-receipt"></i></span>
                        <span>Pemesanan</span>
                    </a>
                    <a href="<?= base_url('admin/payments') ?>" class="sidebar-link <?= str_starts_with($uriPath, 'admin/payments') ? 'active' : '' ?>">
                        <span class="icon-box"><i class="bi bi-credit-card"></i></span>
                        <span>Pembayaran</span>
                    </a>
                    <a href="<?= base_url('admin/tickets-issued') ?>" class="sidebar-link <?= str_starts_with($uriPath, 'admin/tickets-issued') ? 'active' : '' ?>">
                        <span class="icon-box"><i class="bi bi-qr-code"></i></span>
                        <span>E-ticket terbit</span>
                    </a>
                </nav>
            <?php endif; ?>

            <div class="sidebar-section-label">Operasional</div>
            <nav class="sidebar-nav">
                <a href="<?= base_url('admin/checkin') ?>" class="sidebar-link <?= str_starts_with($uriPath, 'admin/checkin') ? 'active' : '' ?>">
                    <span class="icon-box"><i class="bi bi-qr-code-scan"></i></span>
                    <span>Validasi QR</span>
                </a>
                <?php if ($isAdmin): ?>
                    <a href="<?= base_url('admin/users') ?>" class="sidebar-link <?= str_starts_with($uriPath, 'admin/users') ? 'active' : '' ?>">
                        <span class="icon-box"><i class="bi bi-people"></i></span>
                        <span>Pengguna</span>
                    </a>
                <?php endif; ?>
                <a href="<?= base_url('admin/settings') ?>" class="sidebar-link <?= str_starts_with($uriPath, 'admin/settings') ? 'active' : '' ?>">
                    <span class="icon-box"><i class="bi bi-sliders"></i></span>
                    <span>Pengaturan</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="d-flex flex-column gap-2">
                    <div style="font-size: 13px; font-weight: 500; color: var(--ink-primary);"><?= esc($name) ?></div>
                    <div style="font-size: 12px; color: var(--ink-muted);"><?= esc((string) session()->get('user_email')) ?></div>
                    <div class="d-flex gap-2 mt-2">
                        <a href="<?= base_url('/') ?>" class="btn-tk btn-tk-secondary btn-tk-sm flex-fill">Beranda</a>
                        <form action="<?= base_url('logout') ?>" method="post" class="flex-fill m-0">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-tk btn-tk-ghost btn-tk-sm w-100">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <div class="app-main">
            <header class="app-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn-tk btn-tk-secondary btn-tk-sm d-md-none" onclick="document.getElementById('appSidebar').classList.toggle('open')">
                        <i class="bi bi-list"></i>
                    </button>
                    <h1 style="font-size: 16px; font-weight: 500;"><?= esc($pageHeading ?? str_replace(' — TIKETIN', '', $title ?? 'Portal')) ?></h1>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <?= $this->renderSection('topbar_actions') ?>
                </div>
            </header>

            <main class="app-content enter-rise">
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

                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-datatable').forEach(function (tbl) {
                $(tbl).DataTable({
                    pageLength: 10,
                    order: [],
                    language: {
                        search: 'Cari:',
                        lengthMenu: 'Tampilkan _MENU_ baris',
                        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                        zeroRecords: 'Tidak ada data yang cocok',
                        paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                    }
                });
            });
        });
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
