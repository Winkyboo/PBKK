<?php

namespace App\Http\Controllers;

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

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.']);
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan oleh Administrator.']);
        }

        $request->session()->regenerate();

        return redirect()->intended($user->dashboardRoute())
            ->with('success', "Selamat datang kembali, {$user->name}!");
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'min:9', 'max:25'],
            'role' => ['required', 'in:customer,seller'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'store_name' => ['required_if:role,seller', 'nullable', 'string', 'min:3', 'max:120'],
            'store_city' => ['required_if:role,seller', 'nullable', 'string', 'min:2', 'max:80'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar di FolkShop.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'store_name.required_if' => 'Nama toko wajib diisi jika mendaftar sebagai Penjual.',
            'store_city.required_if' => 'Kota toko wajib diisi jika mendaftar sebagai Penjual.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => strtolower(trim($validated['email'])),
                'phone' => $validated['phone'],
                'role' => $validated['role'],
                'is_active' => true,
                'password' => Hash::make($validated['password']),
            ]);

            if ($validated['role'] === User::ROLE_SELLER) {
                $baseSlug = Str::slug($validated['store_name']);
                $slug = $baseSlug;
                $suffix = 1;
                while (Store::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . (++$suffix);
                }

                Store::create([
                    'user_id' => $user->id,
                    'name' => $validated['store_name'],
                    'slug' => $slug,
                    'city' => $validated['store_city'],
                    'phone' => $validated['phone'],
                    'description' => 'Toko resmi ' . $validated['store_name'] . ' di FolkShop.',
                    'is_verified' => false,
                    'status' => 'active',
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->dashboardRoute())
            ->with('success', 'Akun FolkShop Anda berhasil dibuat! Selamat bergabung.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar dari akun.');
    }
}
