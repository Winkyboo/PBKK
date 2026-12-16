@if($isAdminPanel)
    <div class="fs-sidebar-heading">Ringkasan</div>
    <a href="{{ route('admin.dashboard') }}" class="fs-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i><span>Dashboard Admin</span>
    </a>

    <div class="fs-sidebar-heading">Katalog &amp; Mitra</div>
    <a href="{{ route('admin.categories.index') }}" class="fs-sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        <i class="bi bi-tags-fill"></i><span>Kategori Produk</span>
    </a>
    <a href="{{ route('admin.products.index') }}" class="fs-sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
        <i class="bi bi-box-seam-fill"></i><span>Kelola Produk</span>
    </a>
    <a href="{{ route('admin.stores.index') }}" class="fs-sidebar-link {{ request()->routeIs('admin.stores.*') ? 'active' : '' }}">
        <i class="bi bi-shop"></i><span>Toko &amp; Penjual</span>
    </a>
    <a href="{{ route('admin.vouchers.index') }}" class="fs-sidebar-link {{ request()->routeIs('admin.vouchers.*') ? 'active' : '' }}">
        <i class="bi bi-ticket-perforated-fill"></i><span>Voucher Promo</span>
    </a>

    <div class="fs-sidebar-heading">Transaksi &amp; Pengguna</div>
    <a href="{{ route('admin.orders.index') }}" class="fs-sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
        <i class="bi bi-receipt-cutoff"></i><span>Semua Pesanan</span>
    </a>
    <a href="{{ route('admin.payments.index') }}" class="fs-sidebar-link justify-content-between {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
        <span class="d-flex align-items-center gap-2"><i class="bi bi-credit-card-2-front-fill"></i><span>Verifikasi Bayar</span></span>
        @if(($pendingVerificationCount ?? 0) > 0)
            <span class="badge rounded-pill text-white" style="background-color: var(--accent-highlight);">{{ $pendingVerificationCount }}</span>
        @endif
    </a>
    <a href="{{ route('admin.users.index') }}" class="fs-sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i><span>Pengguna &amp; Role</span>
    </a>

    <div class="fs-sidebar-heading">Analitik</div>
    <a href="{{ route('admin.reports.index') }}" class="fs-sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph-fill"></i><span>Laporan Penjualan</span>
    </a>
@else
    <div class="fs-sidebar-heading">Toko Saya</div>
    <a href="{{ route('seller.dashboard') }}" class="fs-sidebar-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i><span>Dashboard Toko</span>
    </a>
    <a href="{{ route('seller.products.index') }}" class="fs-sidebar-link {{ request()->routeIs('seller.products.*') ? 'active' : '' }}">
        <i class="bi bi-box-seam-fill"></i><span>Produk Toko</span>
    </a>
    <a href="{{ route('seller.orders.index') }}" class="fs-sidebar-link justify-content-between {{ request()->routeIs('seller.orders.*') ? 'active' : '' }}">
        <span class="d-flex align-items-center gap-2"><i class="bi bi-bag-check-fill"></i><span>Pesanan Masuk</span></span>
        @if(($sellerPendingOrdersCount ?? 0) > 0)
            <span class="badge rounded-pill text-white" style="background-color: var(--accent-highlight);">{{ $sellerPendingOrdersCount }}</span>
        @endif
    </a>

    <div class="fs-sidebar-heading">Pengaturan &amp; Laporan</div>
    <a href="{{ route('seller.store.edit') }}" class="fs-sidebar-link {{ request()->routeIs('seller.store.*') ? 'active' : '' }}">
        <i class="bi bi-shop-window"></i><span>Profil Toko</span>
    </a>
    <a href="{{ route('seller.reports.index') }}" class="fs-sidebar-link {{ request()->routeIs('seller.reports.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph-fill"></i><span>Laporan Penjualan</span>
    </a>
@endif
