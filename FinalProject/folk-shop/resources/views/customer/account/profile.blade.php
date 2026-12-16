@extends('layouts.storefront')

@section('title', 'Pengaturan Akun — FolkShop')

@section('content')
<div class="container pt-3">
    <div class="row g-4">
        {{-- Left Account Nav --}}
        <div class="col-lg-3">
            <div class="fs-card p-3">
                <div class="d-flex align-items-center gap-3 pb-3 border-bottom mb-3">
                    <div class="fs-store-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                    <div class="min-w-0">
                        <div class="fw-bold text-ink text-truncate">{{ $user->name }}</div>
                        <span class="badge badge-soft-primary">{{ $user->roleLabel() }}</span>
                    </div>
                </div>
                <div class="list-group list-group-flush small">
                    <a href="{{ route('account.profile') }}" class="list-group-item list-group-item-action rounded-2 active bg-primary border-0 mb-1">
                        <i class="bi bi-person-gear me-2"></i>Profil &amp; Keamanan
                    </a>
                    <a href="{{ route('account.addresses.index') }}" class="list-group-item list-group-item-action rounded-2 border-0 mb-1">
                        <i class="bi bi-geo-alt me-2 text-primary"></i>Buku Alamat
                    </a>
                    <a href="{{ route('orders.index') }}" class="list-group-item list-group-item-action rounded-2 border-0 mb-1">
                        <i class="bi bi-bag-check me-2 text-primary"></i>Pesanan Saya
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="list-group-item list-group-item-action rounded-2 border-0">
                        <i class="bi bi-heart me-2 text-primary"></i>Wishlist
                    </a>
                </div>
            </div>
        </div>

        {{-- Right Forms --}}
        <div class="col-lg-9 d-flex flex-column gap-4">
            <div class="fs-card p-4">
                <h5 class="fw-bold text-ink mb-3"><i class="bi bi-person-vcard text-primary me-2"></i>Informasi Profil</h5>
                <form action="{{ route('account.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Alamat Email</label>
                            <input type="email" value="{{ $user->email }}" class="form-control bg-sand" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary rounded-3 mt-3 px-4">Simpan Perubahan</button>
                </form>
            </div>

            <div class="fs-card p-4">
                <h5 class="fw-bold text-ink mb-3"><i class="bi bi-shield-lock text-primary me-2"></i>Ubah Kata Sandi</h5>
                <form action="{{ route('account.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                            <input type="password" name="password" class="form-control" required minlength="8">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-primary rounded-3 mt-3 px-4">Perbarui Kata Sandi</button>
                </form>
            </div>

            @if($user->isCustomer())
                <div class="fs-card p-4" id="buka-toko" style="background:linear-gradient(135deg,#F8FAFC 0%,#FFFFFF 100%);border-color:#CBD5E1;">
                    <h5 class="fs-h3 text-ink mb-1"><i class="bi bi-shop-window text-primary me-2"></i>Mulai Berjualan di FolkShop</h5>
                    <p class="small text-warm-muted mb-3">Upgrade akun Pembeli Anda menjadi Penjual (Seller) gratis dan mulai kelola produk serta pesanan di Seller Center!</p>
                    <form action="{{ route('account.open-store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nama Toko</label>
                                <input type="text" name="store_name" class="form-control" placeholder="Contoh: Studio Craft Surabaya" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Kota Lokasi Toko</label>
                                <input type="text" name="store_city" class="form-control" placeholder="Contoh: Surabaya" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Deskripsi Singkat Toko</label>
                                <input type="text" name="store_description" class="form-control" placeholder="Ceritakan produk unggulan toko Anda...">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-3 mt-3 px-4">
                            <i class="bi bi-rocket-takeoff me-1"></i>Buka Toko Sekarang
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
