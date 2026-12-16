<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FolkShop — Modern Minimalist Marketplace')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/folkshop.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- Sticky Minimalist Top Navigation Bar (64px, #FFFFFF, 1px solid #E4E4E7) --}}
    <header class="fs-header">
        <div class="container">
            <div class="fs-navbar-inner flex-wrap flex-lg-nowrap">
                {{-- Left: Brand Logo + Category Dropdown --}}
                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <a href="{{ route('home') }}" class="fs-brand">
                        <span class="fs-brand-icon"><i class="bi bi-bag-fill"></i></span>
                        <span class="fs-brand-name">FolkShop</span>
                    </a>

                    <div class="dropdown d-none d-md-block">
                        <button class="fs-cat-trigger dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-grid"></i>
                            <span>Kategori</span>
                        </button>
                        <ul class="dropdown-menu mt-2" style="min-width: 240px;">
                            <li>
                                <a class="dropdown-item fw-semibold d-flex align-items-center justify-content-between" href="{{ route('catalog.index') }}">
                                    <span>Semua Produk</span>
                                    <i class="bi bi-arrow-right small text-muted-token"></i>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            @foreach($navCategories as $navCat)
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('catalog.index', ['category' => $navCat->slug]) }}">
                                        <i class="bi {{ $navCat->icon }} text-warm-muted"></i>
                                        <span>{{ $navCat->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Center: Search Bar (Max 50% width, #F4F4F5 surface) --}}
                <div class="fs-nav-search-col">
                    <form action="{{ route('catalog.index') }}" method="GET" class="fs-search-wrap">
                        <i class="bi bi-search text-muted-token ps-1"></i>
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            class="form-control"
                            placeholder="Cari produk, kategori, atau nama toko..."
                            aria-label="Cari produk di FolkShop"
                        >
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <button type="submit" class="btn btn-primary flex-shrink-0">Cari</button>
                    </form>
                </div>

                {{-- Right: Cart Icon + Wishlist + Account / Login --}}
                <div class="d-flex align-items-center gap-1 gap-sm-2">
                    <a href="{{ route('wishlist.index') }}" class="fs-icon-btn d-none d-sm-inline-flex" title="Wishlist">
                        <i class="bi bi-heart"></i>
                        @if($wishlistCount > 0)
                            <span class="fs-icon-badge" id="navWishlistBadge">{{ $wishlistCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('cart.index') }}" class="fs-icon-btn" title="Keranjang Belanja">
                        <i class="bi bi-cart3"></i>
                        @if($cartCount > 0)
                            <span class="fs-icon-badge" id="navCartBadge">{{ $cartCount }}</span>
                        @endif
                    </a>

                    <div class="vr mx-1 d-none d-sm-block" style="height:22px;opacity:0.18;"></div>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-subtle btn-sm d-flex align-items-center gap-2 py-1 px-2 px-sm-3 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:24px;height:24px;font-size:12px;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="d-none d-md-inline text-truncate" style="max-width:100px;">{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end mt-2" style="min-width: 230px;">
                                <li class="px-2 py-2 border-bottom mb-1">
                                    <div class="fw-semibold text-ink small">{{ auth()->user()->name }}</div>
                                    <div class="text-warm-muted fs-caption text-truncate">{{ auth()->user()->email }}</div>
                                    <span class="badge badge-soft-primary mt-1">{{ auth()->user()->roleLabel() }}</span>
                                </li>
                                @if(auth()->user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</a></li>
                                @elseif(auth()->user()->isSeller())
                                    <li><a class="dropdown-item" href="{{ route('seller.dashboard') }}"><i class="bi bi-shop me-2"></i>Seller Center</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('account.profile') }}#buka-toko"><i class="bi bi-shop-window me-2"></i>Buka Toko</a></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-receipt me-2"></i>Pesanan Saya</a></li>
                                <li><a class="dropdown-item" href="{{ route('wishlist.index') }}"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.addresses.index') }}"><i class="bi bi-geo-alt me-2"></i>Buku Alamat</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.profile') }}"><i class="bi bi-person-gear me-2"></i>Pengaturan Akun</a></li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger fw-semibold">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm px-3">Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3 d-none d-sm-inline-block">Daftar</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Session Toast Triggers & Validation Summary --}}
    @if(session('success'))
        <div class="d-none" data-flash-toast="{{ session('success') }}" data-flash-type="success"></div>
    @endif
    @if(session('error'))
        <div class="d-none" data-flash-toast="{{ session('error') }}" data-flash-type="danger"></div>
    @endif

    @if(session('error') || $errors->any())
        <div class="container mt-3">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border rounded-3 d-flex align-items-center gap-2 py-2 px-3 small" role="alert">
                    <i class="bi bi-exclamation-circle-fill text-danger"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border rounded-3 py-2 px-3 small" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Mohon periksa kembali isian berikut:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    {{-- Main Page Content --}}
    <main class="flex-grow-1 pb-5">
        @yield('content')
    </main>

    {{-- Minimalist Light Footer --}}
    <footer class="fs-footer pt-5 pb-4 mt-auto">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="fs-brand-icon"><i class="bi bi-bag-fill"></i></span>
                        <span class="fs-brand-name">FolkShop</span>
                    </div>
                    <p class="small text-warm-muted mb-3" style="max-width:340px;">
                        Platform e-commerce multi-kategori dengan antarmuka bersih, informasi produk yang jelas, dan transaksi multi-seller yang aman.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-white border text-ink fw-medium"><i class="bi bi-shield-check text-success me-1"></i>Transaksi Aman</span>
                        <span class="badge bg-white border text-ink fw-medium"><i class="bi bi-truck me-1"></i>Lacak Resi Real-Time</span>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-ink fw-semibold small mb-3">Jelajahi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('catalog.index') }}">Semua Produk</a></li>
                        <li><a href="{{ route('catalog.index', ['flash_sale' => 1]) }}">Promo Terbatas</a></li>
                        <li><a href="{{ route('catalog.index', ['sort' => 'bestseller']) }}">Produk Terlaris</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-ink fw-semibold small mb-3">Kategori</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        @foreach($navCategories->take(5) as $cat)
                            <li><a href="{{ route('catalog.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-ink fw-semibold small mb-3">Layanan &amp; Mitra</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('register', ['as' => 'seller']) }}">Mulai Berjualan</a></li>
                        <li><a href="{{ route('cart.index') }}">Keranjang Belanja</a></li>
                        <li><a href="{{ route('orders.index') }}">Riwayat Pesanan</a></li>
                        <li class="text-muted-token"><i class="bi bi-envelope me-1"></i>support@folkshop.id</li>
                    </ul>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 gap-2 fs-caption text-warm-muted">
                <div>&copy; {{ date('Y') }} <strong class="text-ink">FolkShop</strong> — Modern Minimalist Multi-Seller E-Commerce.</div>
                <div>Laravel 12 &middot; Bootstrap 5</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/folkshop.js') }}"></script>
    @stack('scripts')
</body>
</html>
