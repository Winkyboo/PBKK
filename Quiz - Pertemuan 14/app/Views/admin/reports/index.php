<?= $this->extend('layouts/admin') ?>

<?php
    $queryStr = http_build_query(array_filter([
        'type'       => $type,
        'start_date' => $startDate,
        'end_date'   => $endDate,
        'event_id'   => $eventId,
    ]));
?>

<?= $this->section('topbar_actions') ?>
    <a href="<?= base_url('admin/reports/export/pdf?' . $queryStr) ?>" class="btn-tk btn-tk-primary btn-tk-sm">
        <i class="bi bi-file-earmark-pdf"></i>
        <span>Unduh PDF</span>
    </a>
    <a href="<?= base_url('admin/reports/export/excel?' . $queryStr) ?>" class="btn-tk btn-tk-secondary btn-tk-sm">
        <i class="bi bi-file-earmark-spreadsheet"></i>
        <span>Unduh Excel</span>
    </a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Report Type Tabs -->
<div class="filter-strip mb-3">
    <?php
        $tabs = [
            'sales'      => 'Penjualan per kategori',
            'events'     => 'Daftar acara',
            'payments'   => 'Transaksi pembayaran',
            'revenue'    => 'Pendapatan per acara',
            'attendance' => 'Peserta & kehadiran',
        ];
    ?>
    <?php foreach ($tabs as $key => $label): ?>
        <a href="<?= base_url('admin/reports?type=' . $key) ?>" class="filter-tab <?= $type === $key ? 'active' : '' ?>">
            <?= esc($label) ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Filter Bar -->
<div class="tk-card tk-card-compact mb-4">
    <form action="<?= base_url('admin/reports') ?>" method="get" class="row g-3 align-items-end">
        <input type="hidden" name="type" value="<?= esc($type) ?>">
        <div class="col-md-4">
            <label class="form-label">Filter acara</label>
            <select name="event_id" class="form-select">
                <option value="">Semua acara</option>
                <?php foreach ($events as $ev): ?>
                    <option value="<?= (int) $ev['id'] ?>" <?= (int) $eventId === (int) $ev['id'] ? 'selected' : '' ?>>
                        <?= esc($ev['event_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Dari tanggal</label>
            <input type="date" name="start_date" class="form-control" value="<?= esc($startDate ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Sampai tanggal</label>
            <input type="date" name="end_date" class="form-control" value="<?= esc($endDate ?? '') ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn-tk btn-tk-ink w-100" style="height: 40px;">Terapkan</button>
        </div>
    </form>
</div>

<!-- Report Preview Table -->
<div class="tk-card tk-card-flush">
    <div class="d-flex justify-content-between align-items-center" style="padding: 18px 20px; border-bottom: 1px solid var(--hairline);">
        <h2 style="font-size: 16px;"><?= esc($dataset['title']) ?></h2>
        <span class="mono" style="font-size: 12px; color: var(--ink-muted);"><?= count($dataset['rows']) ?> baris</span>
    </div>
    <div class="table-responsive">
        <table class="tk-table">
            <thead>
                <tr>
                    <?php foreach ($dataset['headers'] as $h): ?>
                        <th><?= esc($h) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($dataset['rows'])): ?>
                    <tr><td colspan="<?= count($dataset['headers']) ?>" style="color: var(--ink-muted);">Tidak ada data pada filter yang dipilih.</td></tr>
                <?php else: ?>
                    <?php foreach ($dataset['rows'] as $row): ?>
                        <tr>
                            <?php foreach ($row as $cell): ?>
                                <td class="<?= (is_int($cell) || is_float($cell)) ? 'mono' : '' ?>">
                                    <?= esc(is_float($cell) ? format_rupiah($cell) : (string) $cell) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
