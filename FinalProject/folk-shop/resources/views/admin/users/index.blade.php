@extends('layouts.dashboard')

@section('title', 'Pengguna & Role — Admin FolkShop')
@section('page_title', 'Kelola Pengguna & Hak Akses (Role)')
@section('page_subtitle', 'Tambah, ubah role, aktifkan, atau nonaktifkan akun Admin, Penjual, dan Pembeli')

@section('content')
<div class="fs-card p-3 mb-4">
    <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama atau email pengguna...">
        </div>
        <div class="col-md-4">
            <select name="role" class="form-select form-select-sm">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                <option value="seller" {{ request('role') === 'seller' ? 'selected' : '' }}>Penjual (Seller)</option>
                <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Pembeli (Customer)</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-warm-sand btn-sm">Filter</button>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm rounded-3"><i class="bi bi-person-plus me-1"></i>Pengguna</a>
        </div>
    </form>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-folk table-hover align-middle mb-0 small">
            <thead>
                <tr><th>Nama &amp; Email</th><th>Telepon</th><th>Role</th><th>Toko</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="fw-bold text-ink">{{ $user->name }}</div>
                            <small class="text-warm-muted">{{ $user->email }}</small>
                        </td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td>
                            @php
                                $roleBadge = match($user->role) {
                                    'admin' => 'badge-soft-danger',
                                    'seller' => 'badge-soft-primary',
                                    default => 'badge-soft-info',
                                };
                            @endphp
                            <span class="badge {{ $roleBadge }}">{{ $user->roleLabel() }}</span>
                        </td>
                        <td>{{ $user->store->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $user->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-warm-muted">Tidak ada data pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">{{ $users->links() }}</div>
    @endif
</div>
@endsection
