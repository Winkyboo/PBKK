@extends('layouts.dashboard')

@section('title', ($isEdit ? 'Edit Pengguna' : 'Tambah Pengguna') . ' — Admin FolkShop')
@section('page_title', $isEdit ? 'Edit Pengguna: ' . $user->name : 'Tambah Pengguna Baru')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="fs-card p-4">
            <form action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
                @csrf
                @if($isEdit) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Role *</label>
                        <select name="role" class="form-select" id="adminRoleSelect" required>
                            <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Pembeli (Customer)</option>
                            <option value="seller" {{ old('role', $user->role) === 'seller' ? 'selected' : '' }}>Penjual (Seller)</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>
                    @if(!$isEdit)
                        <div class="col-md-6 d-none" id="adminStoreNameWrap">
                            <label class="form-label small fw-bold">Nama Toko (khusus Seller)</label>
                            <input type="text" name="store_name" value="{{ old('store_name') }}" class="form-control">
                        </div>
                        <div class="col-md-6 d-none" id="adminStoreCityWrap">
                            <label class="form-label small fw-bold">Kota Toko (khusus Seller)</label>
                            <input type="text" name="store_city" value="{{ old('store_city', 'Surabaya') }}" class="form-control">
                        </div>
                    @endif
                    <div class="col-12">
                        <label class="form-label small fw-bold">Kata Sandi {{ $isEdit ? '(Kosongkan jika tidak diubah)' : '*' }}</label>
                        <input type="password" name="password" class="form-control" {{ $isEdit ? '' : 'required' }} minlength="8">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="chkUsrActive" value="1" {{ old('is_active', $isEdit ? $user->is_active : true) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold" for="chkUsrActive">Akun Aktif</label>
                        </div>
                    </div>
                </div>

                <div class="border-top mt-4 pt-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-warm-sand rounded-3">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Pengguna' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('adminRoleSelect');
    const w1 = document.getElementById('adminStoreNameWrap');
    const w2 = document.getElementById('adminStoreCityWrap');
    if (sel && w1 && w2) {
        const toggle = () => {
            const isSeller = sel.value === 'seller';
            w1.classList.toggle('d-none', !isSeller);
            w2.classList.toggle('d-none', !isSeller);
        };
        sel.addEventListener('change', toggle);
        toggle();
    }
});
</script>
@endpush
