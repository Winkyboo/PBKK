@extends('layouts.storefront')

@section('title', 'Buku Alamat — FolkShop')

@section('content')
<div class="container pt-3">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="fs-card p-3">
                <div class="list-group list-group-flush small">
                    <a href="{{ route('account.profile') }}" class="list-group-item list-group-item-action rounded-2 border-0 mb-1">
                        <i class="bi bi-person-gear me-2 text-primary"></i>Profil &amp; Keamanan
                    </a>
                    <a href="{{ route('account.addresses.index') }}" class="list-group-item list-group-item-action rounded-2 active bg-primary border-0 mb-1">
                        <i class="bi bi-geo-alt me-2"></i>Buku Alamat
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

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="font-display fw-bold text-ink mb-0">Buku Alamat Pengiriman</h4>
                    <small class="text-warm-muted">Kelola alamat pengiriman Anda untuk checkout lebih cepat</small>
                </div>
                <button type="button" class="btn btn-primary btn-sm rounded-3" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Alamat
                </button>
            </div>

            @if($addresses->isEmpty())
                <div class="fs-card p-5 text-center">
                    <i class="bi bi-geo-alt display-4 text-warm-muted d-block mb-3"></i>
                    <h6 class="fw-bold">Belum Ada Alamat Tersimpan</h6>
                    <p class="small text-warm-muted mb-3">Tambahkan alamat rumah, kos, atau kantor Anda sekarang.</p>
                </div>
            @else
                <div class="row g-3">
                    @foreach($addresses as $addr)
                        <div class="col-md-6">
                            <div class="fs-card p-3 h-100 d-flex flex-column justify-content-between {{ $addr->is_default ? 'border-primary' : '' }}">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold text-ink">{{ $addr->label }}</span>
                                        @if($addr->is_default)
                                            <span class="badge badge-soft-primary">Alamat Utama</span>
                                        @endif
                                    </div>
                                    <div class="small fw-semibold">{{ $addr->recipient_name }} &middot; {{ $addr->phone }}</div>
                                    <p class="small text-warm-muted mt-1 mb-3">{{ $addr->full_address }}</p>
                                </div>
                                <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary js-edit-address"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editAddressModal"
                                        data-action="{{ route('account.addresses.update', $addr) }}"
                                        data-label="{{ $addr->label }}"
                                        data-recipient="{{ $addr->recipient_name }}"
                                        data-phone="{{ $addr->phone }}"
                                        data-address="{{ $addr->address_line }}"
                                        data-city="{{ $addr->city }}"
                                        data-province="{{ $addr->province }}"
                                        data-postal="{{ $addr->postal_code }}"
                                        data-default="{{ $addr->is_default ? '1' : '0' }}"
                                    >
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    @if(! $addr->is_default)
                                        <form action="{{ route('account.addresses.default', $addr) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-warm-sand">Jadikan Utama</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('account.addresses.destroy', $addr) }}" method="POST" onsubmit="return confirm('Hapus alamat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Add Address Modal --}}
<div class="modal fade" id="addAddressModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <form action="{{ route('account.addresses.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <h6 class="modal-title fw-bold">Tambah Alamat Pengiriman</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Label Alamat</label>
                            <input type="text" name="label" class="form-control form-control-sm" placeholder="Rumah / Kos / Kantor" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Nama Penerima</label>
                            <input type="text" name="recipient_name" value="{{ auth()->user()->name }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nomor Telepon</label>
                            <input type="text" name="phone" value="{{ auth()->user()->phone }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Lengkap</label>
                            <textarea name="address_line" rows="2" class="form-control form-control-sm" required></textarea>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Kota / Kabupaten</label>
                            <input type="text" name="city" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Provinsi</label>
                            <input type="text" name="province" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Kode Pos</label>
                            <input type="text" name="postal_code" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_default" id="chkAddrDefault" value="1">
                                <label class="form-check-label small" for="chkAddrDefault">Jadikan sebagai alamat utama</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-warm-sand btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Address Modal --}}
<div class="modal fade" id="editAddressModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <form id="editAddressForm" action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom">
                    <h6 class="modal-title fw-bold">Edit Alamat Pengiriman</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Label Alamat</label>
                            <input type="text" name="label" id="editAddrLabel" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Nama Penerima</label>
                            <input type="text" name="recipient_name" id="editAddrRecipient" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nomor Telepon</label>
                            <input type="text" name="phone" id="editAddrPhone" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Lengkap</label>
                            <textarea name="address_line" id="editAddrLine" rows="2" class="form-control form-control-sm" required></textarea>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Kota / Kabupaten</label>
                            <input type="text" name="city" id="editAddrCity" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Provinsi</label>
                            <input type="text" name="province" id="editAddrProvince" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Kode Pos</label>
                            <input type="text" name="postal_code" id="editAddrPostal" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_default" id="editAddrDefault" value="1">
                                <label class="form-check-label small" for="editAddrDefault">Jadikan sebagai alamat utama</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-warm-sand btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-edit-address').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('editAddressForm').action = btn.dataset.action;
            document.getElementById('editAddrLabel').value = btn.dataset.label || '';
            document.getElementById('editAddrRecipient').value = btn.dataset.recipient || '';
            document.getElementById('editAddrPhone').value = btn.dataset.phone || '';
            document.getElementById('editAddrLine').value = btn.dataset.address || '';
            document.getElementById('editAddrCity').value = btn.dataset.city || '';
            document.getElementById('editAddrProvince').value = btn.dataset.province || '';
            document.getElementById('editAddrPostal').value = btn.dataset.postal || '';
            document.getElementById('editAddrDefault').checked = btn.dataset.default === '1';
        });
    });
});
</script>
@endpush
