<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="filter-strip mb-3">
    <?php $statuses = [null => 'Semua', 'Pending' => 'Pending', 'Paid' => 'Paid', 'Expired' => 'Expired', 'Cancelled' => 'Cancelled']; ?>
    <?php foreach ($statuses as $val => $label): ?>
        <a href="<?= base_url('admin/bookings' . ($val ? '?status=' . $val : '')) ?>" class="filter-tab <?= $activeStatus === $val ? 'active' : '' ?>">
            <?= esc($label) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="tk-card tk-card-flush">
    <div class="table-responsive" style="padding: 16px;">
        <table class="tk-table js-datatable">
            <thead>
                <tr>
                    <th>Kode booking</th>
                    <th>Pelanggan</th>
                    <th>Acara</th>
                    <th>Tanggal pesan</th>
                    <th class="num-col">Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td class="mono" style="font-size: 13px;"><?= esc($b['booking_code']) ?></td>
                        <td>
                            <div style="font-weight: 500;"><?= esc($b['customer_name']) ?></div>
                            <div style="font-size: 12px; color: var(--ink-muted);"><?= esc($b['customer_email']) ?></div>
                        </td>
                        <td><?= esc($b['event_name']) ?></td>
                        <td class="tabular" style="font-size: 13px;"><?= esc(format_date_id($b['booking_date'], true)) ?></td>
                        <td class="num-col mono"><?= esc(format_rupiah($b['total_amount'])) ?></td>
                        <td><span class="tk-badge <?= status_badge_class($b['status']) ?>"><?= esc($b['status']) ?></span></td>
                        <td class="text-end">
                            <a href="<?= base_url('customer/bookings/' . $b['booking_code']) ?>" class="btn-tk btn-tk-secondary btn-tk-sm">Detail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
