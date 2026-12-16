@extends('layouts.dashboard')

@section('title', 'Kelola Kategori — Admin FolkShop')
@section('page_title', 'Kelola Kategori Produk')
@section('page_subtitle', 'Atur kategori utama yang tampil di navigasi dan filter katalog FolkShop')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm rounded-3">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
    </a>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-folk table-hover align-middle mb-0 small">
            <thead>
                <tr>
                    <th style="width:60px;">Urutan</th>
                    <th>Kategori</th>
                    <th>Slug</th>
                    <th>Jumlah Produk</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="text-center fw-bold">{{ $category->sort_order }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fs-category-icon" style="width:36px;height:36px;font-size:1rem;"><i class="bi {{ $category->icon }}"></i></span>
                                <div>
                                    <div class="fw-bold text-ink">{{ $category->name }}</div>
                                    <small class="text-warm-muted">{{ \Illuminate\Support\Str::limit($category->description, 60) }}</small>
                                </div>
                            </div>
                        </td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td><span class="badge badge-soft-primary">{{ $category->products_count }} produk</span></td>
                        <td>
                            <span class="badge {{ $category->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-warm-muted">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
