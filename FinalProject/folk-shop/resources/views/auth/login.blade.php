@extends('layouts.storefront')

@section('title', 'Masuk — FolkShop')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="row justify-content-center align-items-stretch g-4">
        {{-- Left Brand Showcase Panel --}}
        <div class="col-lg-5 d-none d-lg-flex">
            <div class="fs-hero-slide w-100 justify-content-between p-4 p-xl-5">
                <svg class="fs-hero-decor" viewBox="0 0 560 620" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                    <circle cx="470" cy="90" r="160" fill="none" stroke="#FFFFFF" stroke-opacity="0.06" stroke-width="1.5"/>
                    <circle cx="470" cy="90" r="105" fill="#FFFFFF" fill-opacity="0.03" stroke="#FFFFFF" stroke-opacity="0.08" stroke-width="1.2"/>
                    <path d="M0,510 C140,455 310,545 560,445 L560,620 L0,620 Z" fill="#FFFFFF" fill-opacity="0.04"/>
                    <circle cx="110" cy="490" r="3" fill="#FFFFFF" fill-opacity="0.18"/>
                    <circle cx="420" cy="245" r="2.5" fill="#FFFFFF" fill-opacity="0.18"/>
                </svg>

                <div>
                    <span class="badge fs-hero-glass px-3 py-2 rounded-pill mb-4 fw-medium">
                        <i class="bi bi-stars me-1 text-warning"></i>Selamat Datang di FolkShop
                    </span>
                    <h2 class="font-display fw-bold text-white mb-3" style="font-size:2rem;line-height:1.25;">
                        Belanja Kebutuhan Harian dalam Satu Platform
                    </h2>
                    <p class="mb-4" style="color: rgba(255, 255, 255, 0.78); line-height: 1.65;">
                        Temukan produk kurasi dari beragam toko terpercaya, nikmati voucher promo, dan lacak pesanan dengan transparan.
                    </p>
                </div>

                <div class="d-flex flex-column gap-3 small">
                    <div class="d-flex align-items-center gap-3">
                        <span class="rounded-3 fs-hero-glass d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:42px;height:42px;">
                            <i class="bi bi-shop fs-5 text-white"></i>
                        </span>
                        <div>
                            <div class="fw-semibold text-white">Multi-Seller Marketplace</div>
                            <div style="color: rgba(255, 255, 255, 0.72);">Pembeli, Penjual, &amp; Admin terintegrasi</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="rounded-3 fs-hero-glass d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:42px;height:42px;">
                            <i class="bi bi-shield-check fs-5 text-white"></i>
                        </span>
                        <div>
                            <div class="fw-semibold text-white">Checkout Aman &amp; Terstruktur</div>
                            <div style="color: rgba(255, 255, 255, 0.72);">Validasi stok otomatis &amp; banyak metode bayar</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Login Form + Demo Shortcuts --}}
        <div class="col-md-9 col-lg-6 col-xl-5">
            <div class="fs-card p-4 p-md-5 h-100">
                <div class="mb-4">
                    <h1 class="fs-h1 mb-1">Masuk ke Akun</h1>
                    <p class="text-warm-muted small mb-0">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="fw-semibold text-ink text-decoration-underline">Daftar gratis di sini</a>
                    </p>
                </div>

                <form action="{{ route('login.post') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label fw-semibold small text-ink">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-sand border-end-0"><i class="bi bi-envelope text-warm-muted"></i></span>
                            <input
                                type="email"
                                id="loginEmail"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control border-start-0 @error('email') is-invalid @enderror"
                                placeholder="nama@email.com"
                                required
                                autofocus
                            >
                        </div>
                        @error('email')
                            <div class="fs-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="loginPassword" class="form-label fw-semibold small text-ink">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-sand border-end-0"><i class="bi bi-lock text-warm-muted"></i></span>
                            <input
                                type="password"
                                id="loginPassword"
                                name="password"
                                class="form-control border-start-0 @error('password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi"
                                required
                            >
                        </div>
                        @error('password')
                            <div class="fs-field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="rememberMe">Ingat saya</label>
                        </div>
                        <span class="fs-caption text-warm-muted">Password demo: <code>password123</code></span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 mb-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Sekarang
                    </button>
                </form>

                {{-- Quick Demo Account Buttons for Testing / Presentation --}}
                <div class="border-top pt-3">
                    <div class="fs-caption fw-semibold text-warm-muted mb-2 d-flex align-items-center gap-1">
                        <i class="bi bi-lightning-charge-fill text-warning"></i>Isi Cepat Akun Demo (3 Role):
                    </div>
                    <div class="row g-2">
                        <div class="col-4">
                            <button type="button" class="btn btn-subtle btn-sm w-100 py-2" data-demo-fill data-demo-email="rennard@folkshop.id" data-demo-pass="password123">
                                <i class="bi bi-person d-block fs-6 text-ink"></i>
                                <span class="d-block" style="font-size:0.75rem;">Pembeli</span>
                                <span class="d-block text-warm-muted fw-normal" style="font-size:0.67rem;">Rennard</span>
                            </button>
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-subtle btn-sm w-100 py-2" data-demo-fill data-demo-email="willy@folkshop.id" data-demo-pass="password123">
                                <i class="bi bi-shop d-block fs-6 text-ink"></i>
                                <span class="d-block" style="font-size:0.75rem;">Penjual</span>
                                <span class="d-block text-warm-muted fw-normal" style="font-size:0.67rem;">Willy</span>
                            </button>
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-subtle btn-sm w-100 py-2" data-demo-fill data-demo-email="admin@folkshop.id" data-demo-pass="password123">
                                <i class="bi bi-shield-lock d-block fs-6 text-ink"></i>
                                <span class="d-block" style="font-size:0.75rem;">Admin</span>
                                <span class="d-block text-warm-muted fw-normal" style="font-size:0.67rem;">Folkshop</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
