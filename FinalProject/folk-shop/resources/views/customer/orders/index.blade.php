@extends('layouts.storefront')

@section('title', 'Pesanan Saya — FolkShop')

@section('content')
<div class="container pt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="fs-h1 mb-1">Riwayat Pesanan</h1>
            <p class="small text-warm-muted mb-0">Pantau pembayaran, status pengiriman, nomor resi, dan ulas pesanan Anda</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-bag-plus me-1"></i>Belanja Lagi
        </a>
    </div>

    {{-- Horizontal Status Tabs (PRD Section 4.4) --}}
    <div class="fs-status-tabs mb-4">
        @php
            $tabs = [
                'all' => 'Semua',
                'pending_payment' => 'Menunggu Pembayaran',
                'processing' => 'Diproses',
                'shipped' => 'Dikirim',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('orders.index', ['status' => $key]) }}"
               class="fs-status-tab {{ $status === $key ? 'active' : '' }}">
                <span>{{ $label }}</span>
                <span class="badge tabular-nums {{ $status === $key ? 'bg-white text-ink' : 'bg-sand text-warm-muted' }}">{{ $counts[$key] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    @if($orders->isEmpty())
        <div class="fs-empty-state">
            <div class="fs-empty-icon"><i class="bi bi-receipt"></i></div>
            <h2 class="fs-h2 mb-1">Belum Ada Pesanan</h2>
            <p class="small text-warm-muted mb-4">Tidak ada transaksi pada kategori status ini.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary px-4">Jelajahi Produk</a>
        </div>
    @else
        <div class="d-flex flex-column gap-3">
            @foreach($orders as $order)
                <div class="fs-card overflow-hidden">
                    <div class="px-3 py-2 bg-sand border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2 fs-caption">
                            <i class="bi bi-shop text-ink"></i>
                            <a href="{{ route('stores.show', $order->store->slug) }}" class="fw-semibold text-ink text-decoration-none">{{ $order->store->name }}</a>
                            <span class="text-muted-token">&middot;</span>
                            <span class="text-warm-muted tabular-nums">{{ $order->order_code }}</span>
                            <span class="text-muted-token d-none d-sm-inline tabular-nums">&middot; {{ $order->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @if($order->payment)
                                <span class="badge {{ $order->payment->statusBadgeClass() }}">{{ $order->payment->statusLabel() }}</span>
                            @endif
                            <span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span>
                        </div>
                    </div>

                    <div class="p-3">
                        @foreach($order->items as $item)
                            <div class="d-flex align-items-center gap-3 {{ !$loop->last ? 'pb-2 mb-2 border-bottom' : '' }}">
                                <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="rounded-2 border bg-sand" style="width:56px;height:56px;object-fit:cover;">
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-medium text-ink small text-truncate">{{ $item->product_name }}</div>
                                    <div class="fs-caption text-warm-muted tabular-nums">{{ $item->quantity }} &times; @rupiah($item->product_price)</div>
                                </div>
                                <div class="fw-semibold small text-ink tabular-nums">@rupiah($item->subtotal)</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="px-3 py-3 border-top bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="small tabular-nums">
                            @if($order->tracking_number)
                                <span class="text-warm-muted me-2"><i class="bi bi-truck me-1"></i>Resi: <strong class="text-ink">{{ $order->tracking_number }}</strong></span>
                            @endif
                            <span class="text-warm-muted">Total:</span>
                            <span class="fs-6 fw-bold text-ink ms-1">@rupiah($order->total_amount)</span>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('orders.show', $order->order_code) }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                            @if($order->status === 'pending_payment')
                                <a href="{{ route('orders.payment', $order->order_code) }}" class="btn btn-primary btn-sm">
                                    Bayar Sekarang
                                </a>
                            @elseif($order->status === 'shipped')
                                <form action="{{ route('orders.confirm-received', $order->order_code) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa pesanan sudah Anda terima dengan baik?')" class="mb-0">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="bi bi-check2-circle me-1"></i>Konfirmasi Diterima
                                    </button>
                                </form>
                            @elseif($order->status === 'completed')
                                <a href="{{ route('orders.show', $order->order_code) }}#ulasan" class="btn btn-subtle btn-sm">
                                    <i class="bi bi-star me-1 text-warning"></i>Beri Ulasan
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
