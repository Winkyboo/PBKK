<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 32px;">
    <div class="container-shell enter-rise">
        <div class="mb-4">
            <a href="<?= base_url('events/' . $event['slug']) ?>" class="nav-link-quiet d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke detail acara</span>
            </a>
        </div>

        <h1 style="font-size: 28px; margin-bottom: 6px;">Pemesanan tiket</h1>
        <p style="font-size: 14px; color: var(--ink-secondary); margin-bottom: 24px;">
            <?= esc($event['event_name']) ?> &middot; <?= esc(format_date_id($event['event_date'])) ?> &middot; <?= esc($event['venue']) ?>
        </p>

        <form action="<?= base_url('customer/bookings') ?>" method="post" id="bookingForm">
            <?= csrf_field() ?>
            <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">

            <div class="row g-4 align-items-start">
                <div class="col-lg-7">
                    <div class="tk-card mb-4">
                        <h2 style="font-size: 17px; margin-bottom: 16px;">Kategori dan jumlah tiket</h2>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="ticketCategory" class="form-label">Kategori tiket</label>
                                <select name="ticket_category_id" id="ticketCategory" class="form-select" required>
                                    <?php foreach ($tickets as $tc): ?>
                                        <?php $avail = (int) $tc['available_qty']; ?>
                                        <option value="<?= (int) $tc['id'] ?>"
                                                data-price="<?= (float) $tc['price'] ?>"
                                                data-max="<?= min((int) $tc['max_per_order'], $avail) ?>"
                                                data-name="<?= esc($tc['ticket_name']) ?>"
                                                <?= (int) $tc['id'] === (int) $preselected ? 'selected' : '' ?>
                                                <?= $avail <= 0 ? 'disabled' : '' ?>>
                                            <?= esc($tc['ticket_name']) ?> — <?= esc(format_rupiah($tc['price'])) ?> (sisa <?= $avail ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="ticketQty" class="form-label">Jumlah</label>
                                <input type="number" name="quantity" id="ticketQty" class="form-control tabular" value="1" min="1" max="5" required>
                            </div>
                        </div>
                    </div>

                    <div class="tk-card">
                        <h2 style="font-size: 17px; margin-bottom: 6px;">Data peserta</h2>
                        <p style="font-size: 13px; color: var(--ink-secondary); margin-bottom: 16px;">
                            Setiap tiket menerbitkan satu QR Code atas nama peserta masing-masing.
                        </p>
                        <div id="attendeeContainer" class="d-flex flex-column gap-3"></div>
                    </div>
                </div>

                <!-- Perforated Order Summary Stub -->
                <div class="col-lg-5">
                    <div class="ticket-stub">
                        <div class="ticket-stub-top">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h2 style="font-size: 17px;">Ringkasan biaya</h2>
                                <span class="ticket-serial">Reservasi 15 mnt</span>
                            </div>

                            <div class="d-flex flex-column gap-2" style="font-size: 14px;">
                                <div class="d-flex justify-content-between">
                                    <span style="color: var(--ink-secondary);" id="summaryTierLabel">Tiket</span>
                                    <span class="mono" id="summarySubtotal">Rp0</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span style="color: var(--ink-secondary);">Biaya layanan</span>
                                    <span class="mono"><?= esc(format_rupiah($adminFee)) ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span style="color: var(--ink-secondary);">Diskon</span>
                                    <span class="mono">Rp0</span>
                                </div>
                            </div>
                        </div>

                        <div class="ticket-stub-divider"></div>

                        <div class="ticket-stub-bottom" style="display: block;">
                            <div class="d-flex justify-content-between align-items-baseline mb-3">
                                <span style="font-size: 14px; font-weight: 500;">Total pembayaran</span>
                                <span class="mono" style="font-size: 22px; font-weight: 500; color: var(--accent-ink);" id="summaryTotal">Rp0</span>
                            </div>
                            <button type="submit" class="btn-tk btn-tk-primary btn-tk-lg w-100">Buat pemesanan</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
(function () {
    const adminFee   = <?= (float) $adminFee ?>;
    const defaultName  = <?= json_encode((string) session()->get('user_name')) ?>;
    const defaultEmail = <?= json_encode((string) session()->get('user_email')) ?>;
    const catSelect  = document.getElementById('ticketCategory');
    const qtyInput   = document.getElementById('ticketQty');
    const container  = document.getElementById('attendeeContainer');
    const tierLabel  = document.getElementById('summaryTierLabel');
    const subEl      = document.getElementById('summarySubtotal');
    const totalEl    = document.getElementById('summaryTotal');

    function fmtRp(val) {
        return 'Rp' + Math.round(val).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function syncAttendees(count) {
        const existingNames = Array.from(container.querySelectorAll('input[name="attendee_name[]"]')).map(i => i.value);
        const existingEmails = Array.from(container.querySelectorAll('input[name="attendee_email[]"]')).map(i => i.value);
        container.innerHTML = '';

        for (let i = 0; i < count; i++) {
            const n = existingNames[i] !== undefined ? existingNames[i] : (i === 0 ? defaultName : '');
            const e = existingEmails[i] !== undefined ? existingEmails[i] : (i === 0 ? defaultEmail : '');
            const block = document.createElement('div');
            block.style.cssText = 'border: 1px solid var(--hairline); border-radius: 10px; padding: 14px;';
            block.innerHTML = `
                <div style="font-size: 12px; color: var(--ink-muted); margin-bottom: 10px;">Peserta ${i + 1}</div>
                <div class="row g-2">
                    <div class="col-sm-6">
                        <label class="form-label">Nama lengkap</label>
                        <input type="text" name="attendee_name[]" class="form-control" value="${n.replace(/"/g, '&quot;')}" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Email penerima e-ticket</label>
                        <input type="email" name="attendee_email[]" class="form-control" value="${e.replace(/"/g, '&quot;')}" required>
                    </div>
                </div>`;
            container.appendChild(block);
        }
    }

    function recalc() {
        const opt   = catSelect.options[catSelect.selectedIndex];
        const price = parseFloat(opt.dataset.price || 0);
        const max   = Math.max(1, parseInt(opt.dataset.max || 1, 10));
        qtyInput.max = max;
        let qty = parseInt(qtyInput.value || 1, 10);
        if (qty < 1) qty = 1;
        if (qty > max) qty = max;
        qtyInput.value = qty;

        const sub = price * qty;
        tierLabel.textContent = `${opt.dataset.name} × ${qty}`;
        subEl.textContent     = fmtRp(sub);
        totalEl.textContent   = fmtRp(sub + adminFee);
        syncAttendees(qty);
    }

    catSelect.addEventListener('change', recalc);
    qtyInput.addEventListener('input', recalc);
    recalc();
})();
</script>

<?= $this->endSection() ?>
