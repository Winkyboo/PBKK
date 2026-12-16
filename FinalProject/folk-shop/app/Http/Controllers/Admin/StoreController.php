<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        $stores = Store::with('user')
            ->withCount(['products', 'orders'])
            ->latest()
            ->paginate(12);

        return view('admin.stores.index', compact('stores'));
    }

    public function toggleVerify(Store $store): RedirectResponse
    {
        $store->update(['is_verified' => ! $store->is_verified]);
        $status = $store->is_verified ? 'terverifikasi (Official)' : 'batal verifikasi';

        return back()->with('success', "Status toko \"{$store->name}\" diperbarui menjadi {$status}.");
    }

    public function toggleStatus(Store $store): RedirectResponse
    {
        $next = $store->status === 'active' ? 'suspended' : 'active';
        $store->update(['status' => $next]);

        return back()->with('success', "Status operasional toko \"{$store->name}\" diubah menjadi {$next}.");
    }
}
