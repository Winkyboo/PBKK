<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #132238; font-size: 11px; margin: 20px; }
        .head { border-bottom: 2px solid #146bc7; padding-bottom: 12px; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: bold; color: #132238; }
        .meta { font-size: 10px; color: #4a5b73; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #146bc7; color: #ffffff; text-align: left; padding: 8px 10px; font-size: 10px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 8px 10px; font-size: 10px; }
        tr:nth-child(even) td { background: #f8fafd; }
    </style>
</head>
<body>
    <div class="head">
        <div class="title">TIKETIN — <?= esc($dataset['title']) ?></div>
        <div class="meta">Dicetak oleh <?= esc($generatedBy) ?> pada <?= esc($generatedAt) ?> &middot; Total baris: <?= count($dataset['rows']) ?></div>
    </div>
    <table>
        <thead>
            <tr>
                <?php foreach ($dataset['headers'] as $h): ?>
                    <th><?= esc($h) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($dataset['rows'])): ?>
                <tr><td colspan="<?= count($dataset['headers']) ?>">Tidak ada data pada rentang yang dipilih.</td></tr>
            <?php else: ?>
                <?php foreach ($dataset['rows'] as $row): ?>
                    <tr>
                        <?php foreach ($row as $cell): ?>
                            <td><?= esc(is_float($cell) ? format_rupiah($cell) : (string) $cell) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
