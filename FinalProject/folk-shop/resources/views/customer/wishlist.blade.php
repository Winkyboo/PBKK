@extends('layouts.storefront')

@section('title', 'Produk Favorit (Wishlist) — FolkShop')

@section('content')
<div class="container pt-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="font-display fw-bold text-ink mb-0"><i class="bi bi-heart-fill text-danger me-2"></i>Produk Favorit Saya</h4>
            <small class="text-warm-muted">Simpan produk impian Anda untuk dibeli nanti</small>
        </div>
        <a href="{{ route('catalog.index') }}" class="btn btn-warm-sand btn-sm rounded-3">Jelajahi Katalog</a>
    </div>

    @if($wishlists->isEmpty())
        <div class="fs-card p-5 text-center">
            <i class="bi bi-heart display-4 text-warm-muted d-block mb-3"></i>
            <h5 class="fw-bold text-ink">Wishlist Anda Masih Kosong</h5>
            <p class="text-warm-muted small mb-4">Klik tombol "Tambah ke Wishlist" di halaman produk agar mudah ditemukan kembali.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary rounded-3 px-4">Temukan Produk Menarik</a>
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            @foreach($wishlists as $wl)
                @php $product = $wl->product; @endphp
                <div class="col">
                    <div class="d-flex flex-column h-100">
                        <x-product-card :product="$product" :show-quick-cart="false" />
                        <div class="d-flex gap-2 mt-2">
                            <form action="{{ route('cart.store') }}" method="POST" class="flex-grow-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm w-100 rounded-3" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                    <i class="bi bi-cart-plus me-1"></i>+ Keranjang
                                </button>
                            </form>
                            <form action="{{ route('wishlist.toggle', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-3" title="Hapus dari Wishlist">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $wishlists->links() }}</div>
    @endif
</div>
@endsection
