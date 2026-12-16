@extends('layouts.dashboard')

@section('title', 'Voucher Promo — Admin FolkShop')
@section('page_title', 'Kelola Voucher Promo')
@section('page_subtitle', 'Buat dan atur kode diskon persentase maupun potongan nominal untuk pembeli')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.vouchers.create') }}" class="btn btn-primary btn-sm rounded-3">
        <i class="bi bi-plus-lg me-1"></i>Tambah Voucher
    </a>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-folk table-hover align-middle mb-0 small">
            <thead>
                <tr><th>Kode</th><th>Nama Promo</th><th>Diskon</th><th>Min. Belanja</th><th>Kuota</th><th>Berlaku s.d.</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($vouchers as $v)
                    <tr>
                        <td><span class="badge bg-primary fs-6">{{ $v->code }}</span></td>
                        <td class="fw-semibold text-ink">{{ $v->name }}</td>
                        <td>
                            @if($v->type === 'percentage')
                                <strong>{{ (int) $v->value }}%</strong>
                                @if($v->max_discount)
                                    <div class="text-warm-muted" style="font-size:0.72rem;">Maks @rupiah($v->max_discount)</div>
                                @endif
                            @else
                                <strong>@rupiah($v->value)</strong>
                            @endif
                        </td>
                        <td>@rupiah($v->min_purchase)</td>
                        <td>{{ $v->used_count }} / {{ $v->quota }}</td>
                        <td>{{ $v->expires_at ? $v->expires_at->format('d M Y') : 'Tanpa batas' }}</td>
                        <td><span class="badge {{ $v->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $v->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.vouchers.edit', $v) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.vouchers.destroy', $v) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus voucher ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-warm-muted">Belum ada voucher promo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($vouchers->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">{{ $vouchers->links() }}</div>
    @endif
</div>
@endsection
