@extends('layouts.storefront')

@section('title', 'Pembayaran ' . $order->order_code . ' — FolkShop')

@section('content')
<div class="container pt-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-3">
                <a href="{{ route('orders.show', $order->order_code) }}" class="small text-decoration-none text-warm-muted">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Detail Pesanan
                </a>
            </div>

            <div class="fs-card p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 border-bottom mb-4">
                    <div>
                        <h4 class="font-display fw-bold text-ink mb-1">Selesaikan Pembayaran</h4>
                        <div class="small text-warm-muted">Pesanan <strong>{{ $order->order_code }}</strong> &middot; {{ $order->store->name }}</div>
                    </div>
                    <span class="badge {{ $order->payment->statusBadgeClass() }} px-3 py-2">{{ $order->payment->statusLabel() }}</span>
                </div>

                <div class="p-4 rounded-4 bg-sand text-center mb-4">
                    <div class="small text-warm-muted mb-1">Total Tagihan Pembayaran</div>
                    <div class="display-6 fw-bold text-primary mb-2">@rupiah($order->total_amount)</div>
                    <span class="badge bg-white text-ink border px-3 py-2">
                        <i class="bi bi-wallet2 text-primary me-1"></i>{{ $order->payment->methodLabel() }}
                    </span>
                </div>

                {{-- Payment Instruction Details --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border h-100 bg-white">
                            <h6 class="fw-bold text-ink mb-2"><i class="bi bi-info-circle text-primary me-1"></i>Instruksi Pembayaran</h6>
                            @if($order->payment->method === 'bank_transfer')
                                <p class="small text-warm-muted mb-2">Transfer tepat sesuai nominal ke Virtual Account resmi FolkShop:</p>
                                <div class="p-2 rounded-2 bg-sand small">
                                    <div><strong>Bank Mandiri (VA):</strong> <code>8801 2026 {{ str_pad((string) $order->id, 6, '0', STR_PAD_LEFT) }}</code></div>
                                    <div><strong>Atas Nama:</strong> PT FolkShop Nusantara</div>
                                </div>
                            @elseif($order->payment->method === 'qris')
                                <p class="small text-warm-muted mb-2">Pindai kode QRIS di bawah menggunakan aplikasi m-Banking atau E-Wallet Anda:</p>
                                <div class="text-center p-2 bg-sand rounded-3">
                                    <div class="d-inline-block p-2 bg-white border rounded-2">
                                        <i class="bi bi-qr-code display-1 text-ink"></i>
                                    </div>
                                    <div class="small text-warm-muted mt-1">NMID: ID1026000481920 &middot; FolkShop</div>
                                </div>
                            @elseif($order->payment->method === 'ewallet')
                                <p class="small text-warm-muted mb-2">Kirim pembayaran ke nomor E-Wallet resmi FolkShop (GoPay / OVO / DANA):</p>
                                <div class="p-2 rounded-2 bg-sand small">
                                    <div><strong>Nomor Tujuan:</strong> <code>0811-2026-9900</code></div>
                                    <div><strong>Penerima:</strong> FolkShop Official Pay</div>
                                </div>
                            @else
                                <p class="small text-warm-muted mb-0">Pesanan Anda menggunakan metode <strong>COD (Bayar di Tempat)</strong>. Siapkan uang tunai saat paket diterima.</p>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border h-100 bg-white d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="fw-bold text-ink mb-2"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Simulasi Bayar Instan (Demo)</h6>
                                <p class="small text-warm-muted">
                                    Untuk keperluan demo presentasi, Anda dapat mensimulasikan konfirmasi pembayaran gateway secara instan sehingga pesanan langsung diproses penjual.
                                </p>
                            </div>
                            @if($order->status === 'pending_payment')
                                <form action="{{ route('orders.simulate-pay', $order->order_code) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 py-2 rounded-3">
                                        <i class="bi bi-check-circle-fill me-1"></i>Simulasikan Pembayaran Berhasil
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-success small py-2 mb-0"><i class="bi bi-check-circle me-1"></i>Pembayaran sudah lunas!</div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Manual Transfer Proof Upload --}}
                @if($order->status === 'pending_payment' && $order->payment->method !== 'cod')
                    <div class="border-top pt-4">
                        <h6 class="fw-bold text-ink mb-2"><i class="bi bi-upload text-primary me-1"></i>Atau Unggah Bukti Pembayaran (Verifikasi Admin)</h6>
                        <p class="small text-warm-muted mb-3">Unggah screenshot / foto struk transfer (JPG/PNG/WEBP, maks 2MB) agar Admin dapat memverifikasi secara manual di Panel Admin.</p>

                        <form action="{{ route('orders.upload-proof', $order->order_code) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3 align-items-end">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">File Bukti Transfer</label>
                                    <input type="file" name="proof_image" accept="image/*" class="form-control form-control-sm" data-image-preview-input="#proofPreview" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Catatan (Opsional)</label>
                                    <input type="text" name="notes" class="form-control form-control-sm" placeholder="Contoh: Transfer dari BCA a.n. Rennard">
                                </div>
                                <div class="col-12">
                                    <img id="proofPreview" src="{{ $order->payment->proof_url ?? '' }}" alt="Preview Bukti" class="rounded-3 border mb-2 {{ $order->payment->proof_url ? '' : 'd-none' }}" style="max-height:180px;">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary rounded-3 px-4">
                                        <i class="bi bi-cloud-upload me-1"></i>Unggah Bukti Pembayaran
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
