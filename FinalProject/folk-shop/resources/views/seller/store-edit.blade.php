@extends('layouts.dashboard')

@section('title', 'Profil Toko — Seller Center')
@section('page_title', 'Pengaturan Profil Toko')
@section('page_subtitle', 'Perbarui informasi toko yang tampil di halaman storefront FolkShop')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="fs-card p-4">
            <div class="d-flex align-items-center gap-3 pb-3 border-bottom mb-4">
                <div class="fs-store-avatar" style="width:58px;height:58px;font-size:1.25rem;">{{ $store->initials }}</div>
                <div>
                    <h5 class="fw-bold text-ink mb-0">{{ $store->name }}</h5>
                    <div class="small text-warm-muted">
                        URL Toko: <a href="{{ route('stores.show', $store->slug) }}" target="_blank">{{ route('stores.show', $store->slug) }}</a>
                        @if($store->is_verified)
                            <span class="badge badge-soft-primary ms-1"><i class="bi bi-patch-check-fill me-1"></i>Terverifikasi</span>
                        @endif
                    </div>
                </div>
            </div>

            <form action="{{ route('seller.store.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Nama Toko *</label>
                        <input type="text" name="name" value="{{ old('name', $store->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Kota Asal Pengiriman *</label>
                        <input type="text" name="city" value="{{ old('city', $store->city) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Telepon / WhatsApp Toko *</label>
                        <input type="text" name="phone" value="{{ old('phone', $store->phone) }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Alamat Toko</label>
                        <textarea name="address" rows="2" class="form-control">{{ old('address', $store->address) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Deskripsi Toko</label>
                        <textarea name="description" rows="4" class="form-control">{{ old('description', $store->description) }}</textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary rounded-3 mt-4 px-4">Simpan Profil Toko</button>
            </form>
        </div>
    </div>
</div>
@endsection
