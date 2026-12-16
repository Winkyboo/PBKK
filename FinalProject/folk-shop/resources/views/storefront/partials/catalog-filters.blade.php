<form id="{{ $formId }}" action="{{ route('catalog.index') }}" method="GET" data-catalog-loading-trigger>
    @if(request('q'))
        <input type="hidden" name="q" value="{{ request('q') }}">
    @endif
    @if(request('sort'))
        <input type="hidden" name="sort" value="{{ request('sort') }}">
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold text-ink mb-0"><i class="bi bi-sliders text-primary me-2"></i>Filter Pencarian</h6>
        <a href="{{ route('catalog.index') }}" class="small text-decoration-none">Reset</a>
    </div>

    {{-- Category --}}
    <div class="mb-3 pb-3 border-bottom">
        <label class="form-label small fw-bold text-ink">Kategori</label>
        <div class="d-flex flex-column gap-1">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="category" id="{{ $formId }}_cat_all" value="" {{ !request('category') ? 'checked' : '' }}>
                <label class="form-check-label small" for="{{ $formId }}_cat_all">Semua Kategori</label>
            </div>
            @foreach($categories as $cat)
                <div class="form-check d-flex justify-content-between align-items-center">
                    <div>
                        <input class="form-check-input" type="radio" name="category" id="{{ $formId }}_cat_{{ $cat->id }}" value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'checked' : '' }}>
                        <label class="form-check-label small" for="{{ $formId }}_cat_{{ $cat->id }}">{{ $cat->name }}</label>
                    </div>
                    <span class="text-warm-muted" style="font-size:0.72rem;">({{ $cat->products_count }})</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Price Range --}}
    <div class="mb-3 pb-3 border-bottom">
        <label class="form-label small fw-bold text-ink">Rentang Harga (Rp)</label>
        <div class="row g-2">
            <div class="col-6">
                <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control form-control-sm" placeholder="Min" min="0" step="1000">
            </div>
            <div class="col-6">
                <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control form-control-sm" placeholder="Maks" min="0" step="1000">
            </div>
        </div>
    </div>

    {{-- Store City --}}
    <div class="mb-3 pb-3 border-bottom">
        <label for="{{ $formId }}_city" class="form-label small fw-bold text-ink">Lokasi Toko</label>
        <select name="city" id="{{ $formId }}_city" class="form-select form-select-sm">
            <option value="">Semua Kota</option>
            @foreach($cities as $city)
                <option value="{{ $city }}" {{ request('city') === $city ? 'selected' : '' }}>{{ $city }}</option>
            @endforeach
        </select>
    </div>

    {{-- Rating --}}
    <div class="mb-3 pb-3 border-bottom">
        <label class="form-label small fw-bold text-ink">Penilaian Minimal</label>
        <div class="d-flex flex-column gap-1">
            @foreach([4 => '4 Bintang ke atas', 3 => '3 Bintang ke atas'] as $starVal => $starLabel)
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="rating" id="{{ $formId }}_star_{{ $starVal }}" value="{{ $starVal }}" {{ (string) request('rating') === (string) $starVal ? 'checked' : '' }}>
                    <label class="form-check-label small" for="{{ $formId }}_star_{{ $starVal }}">
                        <i class="bi bi-star-fill text-warning"></i> {{ $starLabel }}
                    </label>
                </div>
            @endforeach
            <div class="form-check">
                <input class="form-check-input" type="radio" name="rating" id="{{ $formId }}_star_any" value="" {{ !request('rating') ? 'checked' : '' }}>
                <label class="form-check-label small" for="{{ $formId }}_star_any">Semua Rating</label>
            </div>
        </div>
    </div>

    {{-- Flags --}}
    <div class="mb-3">
        <label class="form-label small fw-bold text-ink">Penawaran &amp; Stok</label>
        <div class="form-check mb-1">
            <input class="form-check-input" type="checkbox" name="flash_sale" id="{{ $formId }}_flash" value="1" {{ request()->boolean('flash_sale') ? 'checked' : '' }}>
            <label class="form-check-label small" for="{{ $formId }}_flash">Flash Deals</label>
        </div>
        <div class="form-check mb-1">
            <input class="form-check-input" type="checkbox" name="discount" id="{{ $formId }}_disc" value="1" {{ request()->boolean('discount') ? 'checked' : '' }}>
            <label class="form-check-label small" for="{{ $formId }}_disc">Sedang Diskon</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="in_stock" id="{{ $formId }}_stock" value="1" {{ request()->boolean('in_stock') ? 'checked' : '' }}>
            <label class="form-check-label small" for="{{ $formId }}_stock">Stok Tersedia</label>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-sm w-100 py-2 rounded-3">
        <i class="bi bi-check2-circle me-1"></i>Terapkan Filter
    </button>
</form>
