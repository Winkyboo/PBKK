<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="tk-card tk-card-flush mb-4">
    <div style="padding: 18px 20px; border-bottom: 1px solid var(--hairline);">
        <h2 style="font-size: 16px;">Daftar transaksi pembayaran</h2>
    </div>
    <div class="table-responsive" style="padding: 16px;">
        <table class="tk-table js-datatable">
            <thead>
                <tr>
                    <th>Referensi</th>
                    <th>Booking</th>
                    <th>Pelanggan &amp; acara</th>
                    <th>Metode</th>
                    <th class="num-col">Nominal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                    <tr>
                        <td class="mono" style="font-size: 13px;"><?= esc($p['payment_reference']) ?></td>
                        <td class="mono" style="font-size: 13px;"><?= esc($p['booking_code']) ?></td>
                        <td>
                            <div style="font-weight: 500;"><?= esc($p['customer_name']) ?></div>
                            <div style="font-size: 12px; color: var(--ink-muted);"><?= esc($p['event_name']) ?></div>
                        </td>
                        <td><?= esc($p['payment_method']) ?></td>
                        <td class="num-col mono"><?= esc(format_rupiah($p['amount'])) ?></td>
                        <td><span class="tk-badge <?= status_badge_class($p['payment_status']) ?>"><?= esc($p['payment_status']) ?></span></td>
                        <td class="text-end">
                            <?php if ($p['payment_status'] === 'Pending' && $p['booking_status'] === 'Pending'): ?>
                                <form action="<?= base_url('admin/payments/' . $p['id'] . '/verify') ?>" method="post" class="m-0" onsubmit="return confirm('Verifikasi pembayaran ini dan terbitkan e-ticket?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-tk btn-tk-primary btn-tk-sm">Verifikasi</button>
                                </form>
                            <?php else: ?>
                                <span style="font-size: 12px; color: var(--ink-muted);"><?= $p['paid_at'] ? esc(format_date_id($p['paid_at'], true)) : '-' ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Gateway Callback Audit Log -->
<div class="tk-card tk-card-flush">
    <div style="padding: 18px 20px; border-bottom: 1px solid var(--hairline);">
        <h2 style="font-size: 16px;">Log notifikasi payment gateway (Idempotency &amp; Signature)</h2>
    </div>
    <div class="table-responsive">
        <table class="tk-table">
            <thead>
                <tr>
                    <th>Gateway Event ID</th>
                    <th>Signature</th>
                    <th>Waktu diproses</th>
                    <th>Ringkasan payload</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr><td colspan="4" style="color: var(--ink-muted);">Belum ada log callback.</td></tr>
                <?php else: ?>
                    <?php foreach ($logs as $lg): ?>
                        <tr>
                            <td class="mono" style="font-size: 12px;"><?= esc($lg['gateway_event_id']) ?></td>
                            <td>
                                <span class="tk-badge <?= $lg['signature_valid'] ? 'badge-tone-positive' : 'badge-tone-negative' ?>">
                                    <?= $lg['signature_valid'] ? 'Valid' : 'Invalid' ?>
                                </span>
                            </td>
                            <td class="tabular" style="font-size: 12px;"><?= esc(format_date_id($lg['processed_at'], true)) ?></td>
                            <td class="mono" style="font-size: 11px; color: var(--ink-secondary); max-width: 360px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?= esc($lg['payload']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
