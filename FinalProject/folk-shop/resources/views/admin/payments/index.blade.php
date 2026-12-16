@extends('layouts.dashboard')

@section('title', 'Verifikasi Pembayaran — Admin FolkShop')
@section('page_title', 'Verifikasi Pembayaran')
@section('page_subtitle', 'Periksa bukti transfer pembeli dan setujui atau tolak pembayaran')

@section('content')
<div class="fs-card p-3 mb-4">
    <div class="d-flex flex-wrap gap-2">
        @php
            $pStatuses = [
                '' => 'Semua',
                'waiting_verification' => 'Menunggu Verifikasi',
                'unpaid' => 'Belum Dibayar',
                'paid' => 'Lunas',
                'rejected' => 'Ditolak',
            ];
        @endphp
        @foreach($pStatuses as $k => $lbl)
            <a href="{{ route('admin.payments.index', ['status' => $k]) }}" class="btn btn-sm {{ $status === $k ? 'btn-primary' : 'btn-warm-sand' }} rounded-3">{{ $lbl }}</a>
        @endforeach
    </div>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-folk table-hover align-middle mb-0 small">
            <thead>
                <tr><th>Kode Bayar &amp; Pesanan</th><th>Pembeli</th><th>Metode</th><th>Nominal</th><th>Bukti</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $pay)
                    <tr>
                        <td>
                            <div class="fw-bold text-ink">{{ $pay->payment_code }}</div>
                            <a href="{{ route('admin.orders.show', $pay->order) }}" class="small text-decoration-none">{{ $pay->order->order_code }}</a>
                        </td>
                        <td>
                            <div>{{ $pay->order->user->name ?? '-' }}</div>
                            <small class="text-warm-muted">{{ $pay->order->store->name ?? '-' }}</small>
                        </td>
                        <td>{{ $pay->methodLabel() }}</td>
                        <td class="fw-bold text-primary">@rupiah($pay->amount)</td>
                        <td>
                            @if($pay->proof_url)
                                <a href="{{ $pay->proof_url }}" target="_blank" class="btn btn-sm btn-warm-sand">
                                    <i class="bi bi-image me-1"></i>Lihat Bukti
                                </a>
                            @else
                                <span class="text-warm-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $pay->statusBadgeClass() }}">{{ $pay->statusLabel() }}</span>
                            @if($pay->notes)
                                <div class="text-warm-muted mt-1" style="font-size:0.72rem;max-width:190px;">{{ $pay->notes }}</div>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @if(in_array($pay->status, ['unpaid', 'waiting_verification', 'rejected'], true) && $pay->order->status === 'pending_payment')
                                <form action="{{ route('admin.payments.approve', $pay) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui pembayaran ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-check-lg me-1"></i>Setujui</button>
                                </form>
                                <form action="{{ route('admin.payments.reject', $pay) }}" method="POST" class="d-inline" onsubmit="return confirm('Tolak pembayaran ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> Tolak</button>
                                </form>
                            @else
                                <span class="text-warm-muted">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-warm-muted">Tidak ada data pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
