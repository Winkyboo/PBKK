@extends('layouts.dashboard')

@section('title', 'Kelola Toko — Admin FolkShop')
@section('page_title', 'Kelola Toko & Penjual')
@section('page_subtitle', 'Verifikasi lencana Official Store dan atur status operasional toko mitra')

@section('content')
<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-folk table-hover align-middle mb-0 small">
            <thead>
                <tr><th>Nama Toko</th><th>Pemilik</th><th>Kota</th><th>Produk</th><th>Pesanan</th><th>Verifikasi</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($stores as $store)
                    <tr>
                        <td>
                            <a href="{{ route('stores.show', $store->slug) }}" target="_blank" class="fw-bold text-ink text-decoration-none">{{ $store->name }}</a>
                            <div class="text-warm-muted" style="font-size:0.74rem;">/{{ $store->slug }}</div>
                        </td>
                        <td>
                            <div>{{ $store->user->name ?? '-' }}</div>
                            <small class="text-warm-muted">{{ $store->user->email ?? '' }}</small>
                        </td>
                        <td>{{ $store->city }}</td>
                        <td>{{ $store->products_count }}</td>
                        <td>{{ $store->orders_count }}</td>
                        <td>
                            <span class="badge {{ $store->is_verified ? 'badge-soft-primary' : 'badge-soft-secondary' }}">
                                {{ $store->is_verified ? 'Official' : 'Reguler' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $store->status === 'active' ? 'badge-soft-success' : 'badge-soft-danger' }}">
                                {{ ucfirst($store->status) }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <form action="{{ route('admin.stores.verify', $store) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                    {{ $store->is_verified ? 'Cabut Official' : 'Verifikasi' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.stores.status', $store) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $store->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                    {{ $store->status === 'active' ? 'Suspend' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-warm-muted">Belum ada toko terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($stores->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">{{ $stores->links() }}</div>
    @endif
</div>
@endsection
