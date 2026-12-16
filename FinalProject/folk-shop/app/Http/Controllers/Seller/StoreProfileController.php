<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StoreProfileController extends Controller
{
    public function edit(): View
    {
        $store = Auth::user()->store;
        abort_unless($store, 403);

        return view('seller.store-edit', compact('store'));
    }

    public function update(Request $request): RedirectResponse
    {
        $store = Auth::user()->store;
        abort_unless($store, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'city' => ['required', 'string', 'min:2', 'max:80'],
            'phone' => ['required', 'string', 'min:8', 'max:25'],
            'address' => ['nullable', 'string', 'max:400'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $store->update($validated);

        return back()->with('success', 'Profil toko berhasil diperbarui.');
    }
}
