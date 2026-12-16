<?php

namespace App\Http\Controllers;

use App\Models\ShippingAddress;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function profile(): View
    {
        $user = Auth::user()->load('store');
        return view('customer.account.profile', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'min:9', 'max:25'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }

    public function openStore(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (! $user->isCustomer()) {
            return back()->with('error', 'Akun Anda sudah memiliki akses Seller atau Admin.');
        }

        $validated = $request->validate([
            'store_name' => ['required', 'string', 'min:3', 'max:120'],
            'store_city' => ['required', 'string', 'min:2', 'max:80'],
            'store_description' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($user, $validated) {
            $baseSlug = Str::slug($validated['store_name']);
            $slug = $baseSlug;
            $i = 1;
            while (Store::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . (++$i);
            }

            Store::create([
                'user_id' => $user->id,
                'name' => $validated['store_name'],
                'slug' => $slug,
                'city' => $validated['store_city'],
                'phone' => $user->phone,
                'description' => ! empty($validated['store_description']) ? $validated['store_description'] : 'Toko resmi ' . $validated['store_name'] . ' di FolkShop.',
                'is_verified' => false,
                'status' => 'active',
            ]);

            $user->update(['role' => User::ROLE_SELLER]);
        });

        return redirect()->route('seller.dashboard')
            ->with('success', 'Selamat! Toko Anda telah dibuka. Mulai tambahkan produk pertama Anda di Seller Center.');
    }

    public function addresses(): View
    {
        $addresses = Auth::user()->shippingAddresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('customer.account.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'min:9', 'max:25'],
            'address_line' => ['required', 'string', 'min:8', 'max:400'],
            'city' => ['required', 'string', 'max:80'],
            'province' => ['required', 'string', 'max:80'],
            'postal_code' => ['required', 'string', 'max:15'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();
        $isDefault = $request->boolean('is_default') || $user->shippingAddresses()->count() === 0;

        if ($isDefault) {
            $user->shippingAddresses()->update(['is_default' => false]);
        }

        ShippingAddress::create(array_merge($validated, [
            'user_id' => $user->id,
            'is_default' => $isDefault,
        ]));

        return redirect()->route('account.addresses.index')
            ->with('success', 'Alamat pengiriman baru berhasil ditambahkan.');
    }

    public function updateAddress(Request $request, ShippingAddress $address): RedirectResponse
    {
        abort_unless($address->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'min:9', 'max:25'],
            'address_line' => ['required', 'string', 'min:8', 'max:400'],
            'city' => ['required', 'string', 'max:80'],
            'province' => ['required', 'string', 'max:80'],
            'postal_code' => ['required', 'string', 'max:15'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('is_default')) {
            Auth::user()->shippingAddresses()->update(['is_default' => false]);
            $validated['is_default'] = true;
        } else {
            unset($validated['is_default']);
        }

        $address->update($validated);

        return redirect()->route('account.addresses.index')
            ->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    public function setDefaultAddress(ShippingAddress $address): RedirectResponse
    {
        abort_unless($address->user_id === Auth::id(), 403);

        Auth::user()->shippingAddresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return redirect()->route('account.addresses.index')
            ->with('success', 'Alamat utama berhasil diubah.');
    }

    public function destroyAddress(ShippingAddress $address): RedirectResponse
    {
        abort_unless($address->user_id === Auth::id(), 403);

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = Auth::user()->shippingAddresses()->latest()->first();
            $next?->update(['is_default' => true]);
        }

        return redirect()->route('account.addresses.index')
            ->with('success', 'Alamat pengiriman berhasil dihapus.');
    }
}
