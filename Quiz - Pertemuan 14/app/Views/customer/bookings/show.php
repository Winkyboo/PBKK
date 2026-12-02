<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="page-section" style="padding-top: 32px;">
    <div class="container-shell enter-rise">
        <div class="mb-4">
            <a href="<?= base_url('customer/bookings') ?>" class="nav-link-quiet d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke riwayat pemesanan</span>
            </a>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="ticket-serial"><?= esc($booking['booking_code']) ?></span>
                    <span class="tk-badge <?= status_badge_class($booking['status']) ?>"><?= esc($booking['status']) ?></span>
                </div>
                <h1 style="font-size: 26px;"><?= esc($booking['event_name']) ?></h1>
                <div style="font-size: 14px; color: var(--ink-secondary); margin-top: 4px;">
                    <?= esc(format_date_id($booking['event_date'])) ?>, <?= esc(substr($booking['start_time'], 0, 5)) ?> WIB &middot; <?= esc($booking['venue']) ?>
                </div>
            </div>

            <?php if ($booking['status'] === 'Pending' && !empty($booking['expired_at'])): ?>
                <div class="tk-card tk-card-compact" style="min-width: 240px;">
                    <div style="font-size: 12px; color: var(--ink-muted);">Batas waktu pembayaran</div>
                    <div class="mono" style="font-size: 22px; font-weight: 500; color: var(--warning);" id="countdownTimer" data-expired="<?= esc(date('c', strtotime($booking['expired_at']))) ?>">--:--</div>
                    <div style="font-size: 12px; color: var(--ink-secondary);">Berakhir <?= esc(format_date_id($booking['expired_at'], true)) ?></div>
                </div>
            <?php endif; ?>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <!-- Invoice Breakdown -->
                <div class="tk-card mb-4">
                    <h2 style="font-size: 17px; margin-bottom: 16px;">Rincian tagihan</h2>
                    <div class="table-responsive">
                        <table class="tk-table">
                            <thead>
                                <tr>
                                    <th>Kategori tiket</th>
                                    <th class="num-col">Harga satuan</th>
                                    <th class="num-col">Jumlah</th>
                                    <th class="num-col">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $it): ?>
                                    <tr>
                                        <td style="font-weight: 500;"><?= esc($it['ticket_name']) ?></td>
                                        <td class="num-col mono"><?= esc(format_rupiah($it['unit_price'])) ?></td>
                                        <td class="num-col mono"><?= (int) $it['quantity'] ?></td>
                                        <td class="num-col mono"><?= esc(format_rupiah($it['subtotal'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex flex-column gap-2 pt-3 mt-2" style="border-top: 1px solid var(--hairline); font-size: 14px;">
                        <div class="d-flex justify-content-between">
                            <span style="color: var(--ink-secondary);">Subtotal tiket</span>
                            <span class="mono"><?= esc(format_rupiah($booking['subtotal'])) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color: var(--ink-secondary);">Biaya admin</span>
                            <span class="mono"><?= esc(format_rupiah($booking['admin_fee'])) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span style="color: var(--ink-secondary);">Diskon</span>
                            <span class="mono">-<?= esc(format_rupiah($booking['discount'])) ?></span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 mt-1" style="border-top: 1px dashed var(--hairline-strong); font-size: 16px; font-weight: 500;">
                            <span>Total pembayaran</span>
                            <span class="mono" style="color: var(--accent-ink);"><?= esc(format_rupiah($booking['total_amount'])) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Issued E-Tickets if Paid -->
                <?php if (!empty($tickets)): ?>
                    <div class="tk-card">
                        <h2 style="font-size: 17px; margin-bottom: 16px;">E-ticket yang diterbitkan</h2>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($tickets as $t): ?>
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3" style="border: 1px solid var(--hairline); border-radius: 10px; padding: 14px;">
                                    <div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="mono" style="font-size: 13px; color: var(--accent-ink);"><?= esc($t['ticket_code']) ?></span>
                                            <span class="tk-badge <?= status_badge_class($t['status']) ?>"><?= esc($t['status']) ?></span>
                                        </div>
                                        <div style="font-size: 14px; font-weight: 500; margin-top: 4px;"><?= esc($t['attendee_name']) ?></div>
                                        <div style="font-size: 12px; color: var(--ink-muted);"><?= esc($t['ticket_name']) ?> &middot; <?= esc($t['attendee_email']) ?></div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="<?= base_url('customer/tickets/' . $t['ticket_code']) ?>" class="btn-tk btn-tk-primary btn-tk-sm">Buka QR</a>
                                        <a href="<?= base_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn-tk btn-tk-secondary btn-tk-sm">Unduh PDF</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Payment Action Panel -->
            <div class="col-lg-5">
                <div class="tk-card mb-4">
                    <h2 style="font-size: 17px; margin-bottom: 16px;">Pembayaran</h2>

                    <?php if ($booking['status'] === 'Pending'): ?>
                        <?php $pendingPay = null; foreach ($payments as $p) { if ($p['payment_status'] === 'Pending') { $pendingPay = $p; break; } } ?>

                        <?php if ($pendingPay): ?>
                            <div style="border: 1px solid var(--hairline-strong); border-radius: 10px; padding: 16px; background: #fafbfd; margin-bottom: 16px;">
                                <div style="font-size: 12px; color: var(--ink-muted);">Referensi pembayaran</div>
                                <div class="mono" style="font-size: 16px; font-weight: 500; margin: 4px 0;"><?= esc($pendingPay['payment_reference']) ?></div>
                                <div style="font-size: 13px; color: var(--ink-secondary);">Metode: <strong><?= esc($pendingPay['payment_method']) ?></strong></div>
                                <div class="mono" style="font-size: 18px; color: var(--accent-ink); margin-top: 8px;"><?= esc(format_rupiah($pendingPay['amount'])) ?></div>
                            </div>

                            <form action="<?= base_url('customer/payments/' . $pendingPay['payment_reference'] . '/simulate') ?>" method="post" class="mb-3">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-tk btn-tk-primary btn-tk-lg w-100">
                                    <i class="bi bi-shield-check"></i>
                                    <span>Konfirmasi bayar (Simulasi Gateway)</span>
                                </button>
                                <div style="font-size: 12px; color: var(--ink-muted); margin-top: 8px;">
                                    Mengirim callback webhook bertanda tangan HMAC-SHA256 ke server untuk verifikasi otomatis dan penerbitan e-ticket.
                                </div>
                            </form>
                        <?php else: ?>
                            <form action="<?= base_url('customer/payments') ?>" method="post" class="mb-3">
                                <?= csrf_field() ?>
                                <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                                <div class="mb-3">
                                    <label for="payment_method" class="form-label">Pilih metode pembayaran</label>
                                    <select name="payment_method" id="payment_method" class="form-select" required>
                                        <option value="QRIS">QRIS (Semua E-Wallet &amp; Mobile Banking)</option>
                                        <option value="Virtual Account BCA">Virtual Account BCA</option>
                                        <option value="Virtual Account Mandiri">Virtual Account Mandiri</option>
                                        <option value="E-Wallet GoPay">E-Wallet GoPay</option>
                                        <option value="E-Wallet OVO">E-Wallet OVO</option>
                                        <option value="Transfer Bank Manual">Transfer Bank Manual</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn-tk btn-tk-primary btn-tk-lg w-100">Buat instruksi pembayaran</button>
                            </form>
                        <?php endif; ?>

                        <form action="<?= base_url('customer/bookings/' . $booking['booking_code'] . '/cancel') ?>" method="post" onsubmit="return confirm('Batalkan pemesanan ini dan lepaskan stok tiket?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-tk btn-tk-danger w-100">Batalkan pemesanan</button>
                        </form>
                    <?php elseif ($booking['status'] === 'Paid'): ?>
                        <div class="tk-alert tk-alert-success mb-0">
                            <i class="bi bi-check-circle"></i>
                            <div>
                                <div style="font-weight: 500;">Pembayaran terverifikasi</div>
                                <div style="font-size: 13px;">Seluruh e-ticket Anda sudah diterbitkan dan siap digunakan saat check-in.</div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="tk-alert tk-alert-error mb-0">
                            <i class="bi bi-x-circle"></i>
                            <span>Transaksi berstatus <?= esc($booking['status']) ?>. Stok tiket telah dikembalikan ke kuota tersedia.</span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Payment History -->
                <?php if (!empty($payments)): ?>
                    <div class="tk-card">
                        <h3 style="font-size: 15px; margin-bottom: 12px;">Histori percobaan pembayaran</h3>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($payments as $p): ?>
                                <div class="d-flex justify-content-between align-items-center" style="font-size: 13px; padding: 10px 0; border-bottom: 1px solid var(--hairline);">
                                    <div>
                                        <div class="mono"><?= esc($p['payment_reference']) ?></div>
                                        <div style="font-size: 12px; color: var(--ink-muted);"><?= esc($p['payment_method']) ?></div>
                                    </div>
                                    <span class="tk-badge <?= status_badge_class($p['payment_status']) ?>"><?= esc($p['payment_status']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const el = document.getElementById('countdownTimer');
    if (!el) return;
    const target = new Date(el.dataset.expired).getTime();
    function tick() {
        const diff = target - Date.now();
        if (diff <= 0) {
            el.textContent = '00:00';
            return;
        }
        const m = Math.floor(diff / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        el.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    }
    tick();
    setInterval(tick, 1000);
})();
</script>

<?= $this->endSection() ?>
