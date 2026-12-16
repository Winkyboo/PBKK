@extends('layouts.dashboard')

@section('title', ($isEdit ? 'Edit Voucher' : 'Tambah Voucher') . ' — Admin FolkShop')
@section('page_title', $isEdit ? 'Edit Voucher: ' . $voucher->code : 'Tambah Voucher Promo Baru')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="fs-card p-4">
            <form action="{{ $isEdit ? route('admin.vouchers.update', $voucher) : route('admin.vouchers.store') }}" method="POST">
                @csrf
                @if($isEdit) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Kode Voucher *</label>
                        <input type="text" name="code" value="{{ old('code', $voucher->code) }}" class="form-control text-uppercase" placeholder="FOLK20" required>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-bold">Nama Promo *</label>
                        <input type="text" name="name" value="{{ old('name', $voucher->name) }}" class="form-control" placeholder="Diskon Akhir Tahun 20%" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Tipe Diskon *</label>
                        <select name="type" class="form-select" required>
                            <option value="percentage" {{ old('type', $voucher->type) === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                            <option value="fixed" {{ old('type', $voucher->type) === 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Nilai Diskon (% atau Rp) *</label>
                        <input type="number" name="value" value="{{ old('value', $voucher->value) }}" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Kuota Pemakaian *</label>
                        <input type="number" name="quota" value="{{ old('quota', $voucher->quota ?? 100) }}" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Minimal Belanja (Rp) *</label>
                        <input type="number" name="min_purchase" value="{{ old('min_purchase', $voucher->min_purchase ?? 0) }}" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Maksimal Diskon (Rp, khusus %)</label>
                        <input type="number" name="max_discount" value="{{ old('max_discount', $voucher->max_discount) }}" class="form-control" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Mulai Berlaku</label>
                        <input type="date" name="starts_at" value="{{ old('starts_at', $voucher->starts_at?->format('Y-m-d')) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Berakhir Pada</label>
                        <input type="date" name="expires_at" value="{{ old('expires_at', $voucher->expires_at?->format('Y-m-d')) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="chkVActive" value="1" {{ old('is_active', $isEdit ? $voucher->is_active : true) ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold" for="chkVActive">Voucher Aktif</label>
                        </div>
                    </div>
                </div>

                <div class="border-top mt-4 pt-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.vouchers.index') }}" class="btn btn-warm-sand rounded-3">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Voucher' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
