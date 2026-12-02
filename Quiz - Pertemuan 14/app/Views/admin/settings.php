<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="tk-card mb-4">
            <h2 style="font-size: 16px; margin-bottom: 16px;">Profil pengelola</h2>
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
                <button type="submit" class="btn-tk btn-tk-primary">Simpan profil</button>
            </form>
        </div>

        <div class="tk-card">
            <h2 style="font-size: 16px; margin-bottom: 12px;">Konfigurasi sistem</h2>
            <div class="d-flex flex-column gap-2" style="font-size: 13px;">
                <div class="d-flex justify-content-between py-1" style="border-bottom: 1px solid var(--hairline);">
                    <span style="color: var(--ink-secondary);">Biaya layanan default</span>
                    <span class="mono"><?= esc(format_rupiah(env('tiketin.adminFee') ?? 5000)) ?></span>
                </div>
                <div class="d-flex justify-content-between py-1" style="border-bottom: 1px solid var(--hairline);">
                    <span style="color: var(--ink-secondary);">Batas waktu pembayaran</span>
                    <span class="mono"><?= (int) (env('tiketin.bookingExpiryMinutes') ?? 15) ?> menit</span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span style="color: var(--ink-secondary);">Endpoint webhook</span>
                    <span class="mono">POST /webhooks/payment</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="tk-card tk-card-flush">
            <div style="padding: 18px 20px; border-bottom: 1px solid var(--hairline);">
                <h2 style="font-size: 16px;">Audit log aktivitas sistem</h2>
            </div>
            <div class="table-responsive">
                <table class="tk-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Aktivitas</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $lg): ?>
                            <tr>
                                <td class="tabular" style="font-size: 12px; color: var(--ink-muted); white-space: nowrap;"><?= esc(format_date_id($lg['created_at'], true)) ?></td>
                                <td class="mono" style="font-size: 12px; color: var(--accent-ink);"><?= esc($lg['activity']) ?></td>
                                <td style="font-size: 13px;"><?= esc($lg['description']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
