<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('store')->latest();

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        $users = $query->paginate(12)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(), 'isEdit' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:25'],
            'role' => ['required', 'in:admin,seller,customer'],
            'password' => ['required', Password::min(8)],
            'is_active' => ['nullable', 'boolean'],
            'store_name' => ['required_if:role,seller', 'nullable', 'string', 'max:120'],
            'store_city' => ['required_if:role,seller', 'nullable', 'string', 'max:80'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active', true),
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        if ($user->isSeller()) {
            $storeName = ! empty($validated['store_name']) ? $validated['store_name'] : 'Toko ' . $user->name;
            Store::create([
                'user_id' => $user->id,
                'name' => $storeName,
                'slug' => Str::slug($storeName) . '-' . $user->id,
                'city' => ! empty($validated['store_city']) ? $validated['store_city'] : 'Surabaya',
                'phone' => $user->phone,
                'status' => 'active',
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna \"{$user->name}\" berhasil ditambahkan.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user, 'isEdit' => true]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:25'],
            'role' => ['required', 'in:admin,seller,customer'],
            'password' => ['nullable', Password::min(8)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isSelf = $user->id === Auth::id();
        if ($isSelf && (! $request->boolean('is_active') || $validated['role'] !== User::ROLE_ADMIN)) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan atau mengubah role akun Admin yang sedang dipakai.');
        }

        $data = [
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        if ($user->isSeller() && ! $user->store) {
            Store::create([
                'user_id' => $user->id,
                'name' => 'Toko ' . $user->name,
                'slug' => Str::slug('toko-' . $user->name) . '-' . $user->id,
                'city' => 'Surabaya',
                'phone' => $user->phone,
                'status' => 'active',
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Data pengguna \"{$user->name}\" berhasil diperbarui.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->orders()->exists()) {
            return back()->with('error', "Pengguna \"{$user->name}\" memiliki riwayat pesanan. Nonaktifkan akun saja alih-alih menghapus permanen.");
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna \"{$name}\" berhasil dihapus.");
    }
}
