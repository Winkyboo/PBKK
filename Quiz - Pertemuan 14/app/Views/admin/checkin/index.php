<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4 align-items-start">
    <!-- Left: Scanner + Manual Input -->
    <div class="col-lg-5">
        <div class="tk-card mb-4">
            <h2 style="font-size: 17px; margin-bottom: 6px;">Pemindai QR check-in</h2>
            <p style="font-size: 13px; color: var(--ink-secondary); margin-bottom: 16px;">
                Pilih acara aktif, lalu pindai QR Code peserta atau masukkan kode tiket secara manual.
            </p>

            <div class="mb-3">
                <label for="checkinEventId" class="form-label">Filter acara (opsional)</label>
                <select id="checkinEventId" class="form-select">
                    <option value="">Semua acara sesuai hak akses</option>
                    <?php foreach ($events as $ev): ?>
                        <option value="<?= (int) $ev['id'] ?>" <?= (int) $selectedEvent === (int) $ev['id'] ? 'selected' : '' ?>>
                            <?= esc($ev['event_name']) ?> (<?= esc(format_date_id($ev['event_date'])) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Live Camera Scanner Box -->
            <div style="border: 1px solid var(--hairline-strong); border-radius: 10px; padding: 12px; background: #fafbfd; margin-bottom: 16px;">
                <div id="qrReader" style="width: 100%; min-height: 220px; border-radius: 8px; overflow: hidden; background: #eff2f7; display: flex; align-items: center; justify-content: center; color: var(--ink-muted); font-size: 13px;">
                    Kamera belum diaktifkan
                </div>
                <div class="d-flex gap-2 mt-2">
                    <button type="button" id="btnStartCam" class="btn-tk btn-tk-secondary btn-tk-sm flex-fill">
                        <i class="bi bi-camera"></i>
                        <span>Aktifkan kamera</span>
                    </button>
                    <button type="button" id="btnStopCam" class="btn-tk btn-tk-ghost btn-tk-sm" disabled>Matikan</button>
                </div>
            </div>

            <!-- Manual Ticket Code / QR Token Validation Form -->
            <form id="manualCheckinForm" action="<?= base_url('admin/checkin/validate') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label for="qrTokenInput" class="form-label">Kode tiket atau token QR</label>
                    <div class="d-flex gap-2">
                        <input type="text" id="qrTokenInput" name="qr_token" class="form-control mono" placeholder="Contoh: ETK-260102" autocomplete="off" required>
                        <button type="submit" class="btn-tk btn-tk-primary" style="height: 40px;">Validasi</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Live Validation Result Card -->
        <div id="scanResultBox" class="tk-card" style="display: none;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span id="resStatusBadge" class="tk-badge badge-tone-positive">Valid</span>
                <span id="resTime" class="mono" style="font-size: 12px; color: var(--ink-muted);"></span>
            </div>
            <h3 id="resMessage" style="font-size: 16px; margin-bottom: 12px;"></h3>
            <div id="resDetails" style="font-size: 13px; color: var(--ink-secondary); display: flex; flex-direction: column; gap: 4px;"></div>
        </div>
    </div>

    <!-- Right: Check-in History Table -->
    <div class="col-lg-7">
        <div class="tk-card tk-card-flush">
            <div class="d-flex justify-content-between align-items-center" style="padding: 18px 20px; border-bottom: 1px solid var(--hairline);">
                <h2 style="font-size: 16px;">Riwayat validasi terbaru</h2>
                <span class="mono" style="font-size: 12px; color: var(--ink-muted);"><?= count($history) ?> catatan</span>
            </div>
            <div class="table-responsive">
                <table class="tk-table" id="checkinHistoryTable">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Kode tiket</th>
                            <th>Peserta</th>
                            <th>Acara</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($history)): ?>
                            <tr><td colspan="5" style="color: var(--ink-muted);">Belum ada riwayat check-in.</td></tr>
                        <?php else: ?>
                            <?php foreach ($history as $h): ?>
                                <tr>
                                    <td class="tabular" style="font-size: 12px; color: var(--ink-secondary);"><?= esc(format_date_id($h['checkin_time'], true)) ?></td>
                                    <td class="mono" style="font-size: 12px;"><?= esc($h['ticket_code']) ?></td>
                                    <td>
                                        <div style="font-weight: 500; font-size: 13px;"><?= esc($h['attendee_name']) ?></div>
                                        <div style="font-size: 11px; color: var(--ink-muted);"><?= esc($h['ticket_name']) ?></div>
                                    </td>
                                    <td style="font-size: 13px;"><?= esc($h['event_name']) ?></td>
                                    <td>
                                        <span class="tk-badge <?= status_badge_class($h['status']) ?>"><?= esc(ucfirst($h['status'])) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(function () {
    const form       = document.getElementById('manualCheckinForm');
    const tokenInput = document.getElementById('qrTokenInput');
    const eventSel   = document.getElementById('checkinEventId');
    const resBox     = document.getElementById('scanResultBox');
    const resBadge   = document.getElementById('resStatusBadge');
    const resTime    = document.getElementById('resTime');
    const resMsg     = document.getElementById('resMessage');
    const resDet     = document.getElementById('resDetails');
    const csrfName   = <?= json_encode(csrf_token()) ?>;
    const csrfHash   = <?= json_encode(csrf_hash()) ?>;

    let isSubmitting = false;

    async function validateCode(code) {
        if (!code || isSubmitting) return;
        isSubmitting = true;

        const body = new URLSearchParams();
        body.append(csrfName, csrfHash);
        body.append('qr_token', code);
        if (eventSel.value) body.append('event_id', eventSel.value);

        try {
            const resp = await fetch(<?= json_encode(base_url('admin/checkin/validate')) ?>, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: body.toString()
            });
            const data = await resp.json();
            renderResult(data);
            if (data.ok) {
                tokenInput.value = '';
                prependHistoryRow(data);
            }
        } catch (err) {
            renderResult({ ok: false, message: 'Gagal terhubung ke server validasi' });
        } finally {
            isSubmitting = false;
        }
    }

    function renderResult(data) {
        resBox.style.display = 'block';
        resBadge.className = 'tk-badge ' + (data.ok ? 'badge-tone-positive' : 'badge-tone-negative');
        resBadge.textContent = data.ok ? 'Check-in valid' : 'Ditolak';
        resTime.textContent = new Date().toLocaleTimeString('id-ID');
        resMsg.textContent = data.message || '';

        if (data.ticket) {
            resDet.innerHTML = `
                <div><strong>Peserta:</strong> ${data.ticket.attendee_name} (${data.ticket.attendee_email})</div>
                <div><strong>Kode tiket:</strong> <span class="mono">${data.ticket.ticket_code}</span> &middot; ${data.ticket.ticket_name}</div>
                <div><strong>Acara:</strong> ${data.ticket.event_name}</div>
            `;
        } else {
            resDet.innerHTML = '';
        }
    }

    function prependHistoryRow(data) {
        if (!data.ticket) return;
        const tbody = document.querySelector('#checkinHistoryTable tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="tabular" style="font-size: 12px;">Baru saja</td>
            <td class="mono" style="font-size: 12px;">${data.ticket.ticket_code}</td>
            <td><div style="font-weight:500;font-size:13px;">${data.ticket.attendee_name}</div><div style="font-size:11px;color:var(--ink-muted);">${data.ticket.ticket_name}</div></td>
            <td style="font-size: 13px;">${data.ticket.event_name}</td>
            <td><span class="tk-badge badge-tone-positive">Success</span></td>
        `;
        tbody.prepend(tr);
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        validateCode(tokenInput.value.trim());
    });

    // Live camera scanner with html5-qrcode
    let scanner = null;
    const btnStart = document.getElementById('btnStartCam');
    const btnStop  = document.getElementById('btnStopCam');

    btnStart.addEventListener('click', async function () {
        if (typeof Html5Qrcode === 'undefined') return;
        document.getElementById('qrReader').innerHTML = '';
        scanner = new Html5Qrcode('qrReader');
        try {
            await scanner.start(
                { facingMode: 'environment' },
                { fps: 8, qrbox: { width: 200, height: 200 } },
                (decodedText) => {
                    tokenInput.value = decodedText;
                    validateCode(decodedText);
                }
            );
            btnStart.disabled = true;
            btnStop.disabled = false;
        } catch (err) {
            document.getElementById('qrReader').textContent = 'Kamera tidak tersedia, gunakan input manual di bawah';
        }
    });

    btnStop.addEventListener('click', async function () {
        if (scanner) {
            await scanner.stop();
            scanner = null;
        }
        document.getElementById('qrReader').textContent = 'Kamera dimatikan';
        btnStart.disabled = false;
        btnStop.disabled = true;
    });
})();
</script>
<?= $this->endSection() ?>
