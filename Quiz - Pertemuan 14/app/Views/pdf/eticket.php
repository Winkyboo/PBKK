<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #132238; background: #ffffff; margin: 0; padding: 28px; font-size: 12px; }
        .stub { border: 1.5px solid #cbd6e2; border-radius: 12px; overflow: hidden; }
        .stub-header { background: #146bc7; color: #ffffff; padding: 20px 24px; }
        .brand { font-size: 15px; font-weight: bold; letter-spacing: 0.5px; }
        .event-title { font-size: 20px; font-weight: bold; margin-top: 8px; }
        .stub-body { padding: 24px; }
        table.meta { width: 100%; border-collapse: collapse; }
        table.meta td { padding: 8px 4px; vertical-align: top; }
        .label { font-size: 10px; color: #66778f; display: block; margin-bottom: 3px; }
        .value { font-size: 13px; color: #132238; font-weight: bold; }
        .mono { font-family: DejaVu Sans Mono, monospace; }
        .tear { border-top: 1.5px dashed #cbd6e2; margin: 18px 0; }
        .qr-wrap { text-align: center; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; display: inline-block; }
        .status-pill { display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: bold; background: #eaf4fe; color: #0f5aad; }
        .footer-note { margin-top: 18px; font-size: 10px; color: #66778f; }
    </style>
</head>
<body>
    <div class="stub">
        <div class="stub-header">
            <div class="brand">TIKETIN — Electronic Admission Pass</div>
            <div class="event-title"><?= esc($ticket['event_name']) ?></div>
        </div>
        <div class="stub-body">
            <table class="meta">
                <tr>
                    <td style="width: 66%;">
                        <table class="meta">
                            <tr>
                                <td style="width: 50%;">
                                    <span class="label">Nomor Tiket</span>
                                    <span class="value mono"><?= esc($ticket['ticket_code']) ?></span>
                                </td>
                                <td style="width: 50%;">
                                    <span class="label">Nomor Booking</span>
                                    <span class="value mono"><?= esc($ticket['booking_code']) ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="label">Nama Peserta</span>
                                    <span class="value"><?= esc($ticket['attendee_name']) ?></span>
                                </td>
                                <td>
                                    <span class="label">Email Peserta</span>
                                    <span class="value"><?= esc($ticket['attendee_email']) ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="label">Kategori Tiket</span>
                                    <span class="value"><?= esc($ticket['ticket_name']) ?></span>
                                </td>
                                <td>
                                    <span class="label">Status Validasi</span>
                                    <span class="status-pill"><?= esc($ticket['status']) ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="label">Tanggal &amp; Waktu</span>
                                    <span class="value"><?= esc(format_date_id($ticket['event_date'])) ?>, <?= esc(substr($ticket['start_time'], 0, 5)) ?> - <?= esc(substr($ticket['end_time'], 0, 5)) ?> WIB</span>
                                </td>
                                <td>
                                    <span class="label">Lokasi</span>
                                    <span class="value"><?= esc($ticket['venue']) ?></span>
                                    <div style="font-size: 10px; color: #4a5b73; margin-top: 2px;"><?= esc($ticket['address']) ?></div>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 34%; text-align: right;">
                        <div class="qr-wrap">
                            <img src="<?= $qrDataUri ?>" alt="QR Code" style="width: 150px; height: 150px;">
                            <div class="mono" style="font-size: 9px; color: #4a5b73; margin-top: 6px;"><?= esc(substr($ticket['qr_token'], 0, 20)) ?>...</div>
                        </div>
                    </td>
                </tr>
            </table>
            <div class="tear"></div>
            <div class="footer-note">
                Tunjukkan QR Code ini kepada petugas check-in di pintu masuk acara. Satu tiket berlaku untuk satu peserta dan satu kali pemindaian check-in. Diterbitkan pada <?= esc(format_date_id($ticket['issued_at'], true)) ?>.
            </div>
        </div>
    </div>
</body>
</html>
