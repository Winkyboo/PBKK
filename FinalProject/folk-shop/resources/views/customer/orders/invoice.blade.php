<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->order_code }} — FolkShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/folkshop.css') }}" rel="stylesheet">
</head>
<body class="bg-cream py-4">
<div class="container" style="max-width:820px;">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <a href="{{ url()->previous() }}" class="btn btn-warm-sand btn-sm rounded-3">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary btn-sm rounded-3">
            <i class="bi bi-printer me-1"></i>Cetak / Simpan PDF
        </button>
    </div>

    <div class="fs-card p-4 p-md-5 bg-white">
        <div class="d-flex flex-wrap justify-content-between align-items-start border-bottom pb-4 mb-4 gap-3">
            <div>
                <h2 class="font-display fw-bold text-primary mb-1">FolkShop</h2>
                <div class="small text-warm-muted">Marketplace TOKOKU Multi-Seller Indonesia</div>
                <div class="small text-warm-muted">support@folkshop.id</div>
            </div>
            <div class="text-md-end">
                <h5 class="fw-bold text-ink mb-1">INVOICE PEMBAYARAN</h5>
                <div class="small"><strong>No. Pesanan:</strong> {{ $order->order_code }}</div>
                <div class="small"><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y, H:i') }} WIB</div>
                <div class="mt-2">
                    <span class="badge {{ $order->statusBadgeClass() }} px-3 py-1">{{ $order->statusLabel() }}</span>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4 small">
            <div class="col-md-6">
                <div class="text-warm-muted text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Diterbitkan Atas Nama Penjual</div>
                <div class="fw-bold text-ink fs-6">{{ $order->store->name }}</div>
                <div class="text-warm-muted">{{ $order->store->city }} &middot; {{ $order->store->phone }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-warm-muted text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Tujuan Pengiriman (Pembeli)</div>
                <div class="fw-bold text-ink fs-6">{{ $order->shipping_recipient }}</div>
                <div class="text-warm-muted">{{ $order->shipping_phone }}</div>
                <div class="text-warm-muted">
                    {{ $order->shipping_address }}, {{ $order->shipping_city }}{{ $order->shipping_province ? ', ' . $order->shipping_province : '' }} {{ $order->shipping_postal_code }}
                </div>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle small">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th class="text-end" style="width:140px;">Harga Satuan</th>
                        <th class="text-center" style="width:80px;">Qty</th>
                        <th class="text-end" style="width:150px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td class="fw-semibold text-ink">{{ $item->product_name }}</td>
                            <td class="text-end">@rupiah($item->product_price)</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end fw-semibold">@rupiah($item->subtotal)</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row justify-content-between align-items-start g-3">
            <div class="col-md-6 small">
                <div class="p-3 rounded-3 bg-sand">
                    <div class="fw-bold text-ink mb-1">Informasi Pengiriman &amp; Pembayaran</div>
                    <div>Kurir: <strong>{{ $order->shipping_method }}</strong></div>
                    <div>No. Resi: <strong>{{ $order->tracking_number ?? '-' }}</strong></div>
                    <div>Metode Bayar: <strong>{{ $order->payment?->methodLabel() ?? '-' }}</strong></div>
                    <div>Status Bayar: <strong>{{ $order->payment?->statusLabel() ?? '-' }}</strong></div>
                </div>
            </div>
            <div class="col-md-5 small">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-warm-muted">Subtotal Produk</span>
                    <span class="fw-semibold">@rupiah($order->subtotal)</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-warm-muted">Ongkos Kirim</span>
                    <span class="fw-semibold">@rupiah($order->shipping_cost)</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Diskon Voucher</span>
                        <span class="fw-semibold">- @rupiah($order->discount_amount)</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between border-top pt-2 fs-5 fw-bold">
                    <span class="text-ink">Total Tagihan</span>
                    <span class="text-primary">@rupiah($order->total_amount)</span>
                </div>
            </div>
        </div>

        <div class="border-top mt-4 pt-3 text-center small text-warm-muted">
            Invoice ini sah dan diterbitkan otomatis oleh sistem <strong>FolkShop (TOKOKU)</strong>.
        </div>
    </div>
</div>
</body>
</html>
