@extends('layouts.storefront')

@section('title', 'Daftar Akun — FolkShop')

@section('content')
@php
    $defaultRole = old('role', request('as') === 'seller' ? 'seller' : 'customer');
@endphp
<div class="container py-4 py-lg-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-7 col-xl-6">
            <div class="fs-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="badge badge-soft-primary px-3 py-2 rounded-pill mb-2">Bergabung di FolkShop</span>
                    <h1 class="fs-h1 mb-1">Buat Akun Baru</h1>
                    <p class="text-warm-muted small mb-0">
                        Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-ink text-decoration-underline">Masuk di sini</a>
                    </p>
                </div>

                <form action="{{ route('register.post') }}" method="POST" novalidate>
                    @csrf

                    {{-- Role Choice --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold small d-block mb-2">Daftar Sebagai</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="role" id="roleCustomer" value="customer" data-role-toggle {{ $defaultRole === 'customer' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary w-100 py-3 rounded-3 text-start d-flex align-items-center gap-2" for="roleCustomer">
                                    <i class="bi bi-bag-heart fs-4"></i>
                                    <span>
                                        <span class="d-block fw-bold small">Pembeli</span>
                                        <span class="d-block opacity-75" style="font-size:0.72rem;">Belanja &amp; kumpulkan promo</span>
                                    </span>
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="role" id="roleSeller" value="seller" data-role-toggle {{ $defaultRole === 'seller' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary w-100 py-3 rounded-3 text-start d-flex align-items-center gap-2" for="roleSeller">
                                    <i class="bi bi-shop-window fs-4"></i>
                                    <span>
                                        <span class="d-block fw-bold small">Penjual (Seller)</span>
                                        <span class="d-block opacity-75" style="font-size:0.72rem;">Buka toko &amp; jual produk</span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="regName" class="form-label fw-semibold small">Nama Lengkap</label>
                            <input type="text" id="regName" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Adriel Mahira Dharma" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="regEmail" class="form-label fw-semibold small">Alamat Email</label>
                            <input type="email" id="regEmail" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="adriel@email.com" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="regPhone" class="form-label fw-semibold small">Nomor Telepon / WhatsApp</label>
                            <input type="text" id="regPhone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxxxxxx" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Conditional Seller Store Fields --}}
                        <div id="sellerStoreFields" class="col-12 {{ $defaultRole === 'seller' ? '' : 'd-none' }}">
                            <div class="p-3 rounded-3 bg-sand border">
                                <div class="fw-bold small text-ink mb-2"><i class="bi bi-shop me-1 text-primary"></i>Informasi Toko Baru Anda</div>
                                <div class="row g-3">
                                    <div class="col-md-7">
                                        <label for="storeName" class="form-label fw-semibold small">Nama Toko</label>
                                        <input type="text" id="storeName" name="store_name" value="{{ old('store_name') }}" class="form-control @error('store_name') is-invalid @enderror" placeholder="Contoh: Kopi & Karya Studio">
                                        @error('store_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-5">
                                        <label for="storeCity" class="form-label fw-semibold small">Kota Toko</label>
                                        <input type="text" id="storeCity" name="store_city" value="{{ old('store_city') }}" class="form-control @error('store_city') is-invalid @enderror" placeholder="Contoh: Surabaya">
                                        @error('store_city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="regPassword" class="form-label fw-semibold small">Kata Sandi</label>
                            <input type="password" id="regPassword" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="regPasswordConfirm" class="form-label fw-semibold small">Konfirmasi Kata Sandi</label>
                            <input type="password" id="regPasswordConfirm" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 mt-4">
                        <i class="bi bi-person-plus-fill me-1"></i>Daftar &amp; Mulai Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
