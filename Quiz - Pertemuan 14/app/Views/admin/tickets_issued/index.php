<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="tk-card tk-card-flush">
    <div style="padding: 18px 20px; border-bottom: 1px solid var(--hairline);">
        <h2 style="font-size: 16px;">Daftar e-ticket yang diterbitkan</h2>
    </div>
    <div class="table-responsive" style="padding: 16px;">
        <table class="tk-table js-datatable">
            <thead>
                <tr>
                    <th>Kode tiket</th>
                    <th>Peserta</th>
                    <th>Acara &amp; kategori</th>
                    <th>Booking</th>
                    <th>Status</th>
                    <th>Diterbitkan</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td class="mono" style="font-size: 13px; color: var(--accent-ink);"><?= esc($t['ticket_code']) ?></td>
                        <td>
                            <div style="font-weight: 500;"><?= esc($t['attendee_name']) ?></div>
                            <div style="font-size: 12px; color: var(--ink-muted);"><?= esc($t['attendee_email']) ?></div>
                        </td>
                        <td>
                            <div><?= esc($t['event_name']) ?></div>
                            <div style="font-size: 12px; color: var(--ink-muted);"><?= esc($t['ticket_name']) ?></div>
                        </td>
                        <td class="mono" style="font-size: 12px;"><?= esc($t['booking_code']) ?></td>
                        <td><span class="tk-badge <?= status_badge_class($t['status']) ?>"><?= esc($t['status']) ?></span></td>
                        <td class="tabular" style="font-size: 12px;"><?= esc(format_date_id($t['issued_at'], true)) ?></td>
                        <td class="text-end">
                            <a href="<?= base_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn-tk btn-tk-secondary btn-tk-sm">PDF</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
