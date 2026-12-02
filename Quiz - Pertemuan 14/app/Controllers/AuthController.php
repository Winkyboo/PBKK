<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole((string) session()->get('user_role'));
        }

        return view('auth/login', ['title' => 'Masuk — TIKETIN']);
    }

    public function processLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->findWithRoleByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak sesuai');
        }

        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan oleh administrator');
        }

        session()->regenerate();
        session()->set([
            'logged_in'  => true,
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role_name'],
        ]);

        (new ActivityLogService())->log((int) $user['id'], 'auth.login', 'Login berhasil sebagai ' . $user['role_name']);

        return $this->redirectByRole($user['role_name']);
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole((string) session()->get('user_role'));
        }

        return view('auth/register', ['title' => 'Daftar Akun — TIKETIN']);
    }

    public function processRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'permit_empty|max_length[30]',
            'password'         => 'required|min_length[6]|max_length[100]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $customerRole = (new RoleModel())->findByName('customer');
        $userModel    = new UserModel();
        $userModel->insert([
            'role_id'  => $customerRole ? (int) $customerRole['id'] : 4,
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'status'   => 'active',
        ]);

        $newUserId = (int) $userModel->getInsertID();
        (new ActivityLogService())->log($newUserId, 'auth.register', 'Registrasi akun customer baru');

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat, silakan masuk menggunakan email Anda');
    }

    public function forgotPassword()
    {
        return view('auth/forgot', ['title' => 'Atur Ulang Kata Sandi — TIKETIN']);
    }

    public function processForgotPassword()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $model = new UserModel();
        $user  = $model->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email tidak ditemukan pada sistem');
        }

        $token   = bin2hex(random_bytes(20));
        $expires = date('Y-m-d H:i:s', strtotime('+30 minutes'));
        $model->update($user['id'], [
            'reset_token'      => $token,
            'reset_expires_at' => $expires,
        ]);

        (new ActivityLogService())->log((int) $user['id'], 'auth.forgot_password', 'Meminta tautan atur ulang kata sandi');

        return redirect()->to('/reset-password/' . $token)
            ->with('success', 'Tautan atur ulang kata sandi telah dibuat (mode pengembangan lokal langsung membuka formulir reset)');
    }

    public function resetPassword(string $token)
    {
        $user = (new UserModel())
            ->where('reset_token', $token)
            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
            ->first();

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Token atur ulang kata sandi tidak sah atau sudah kedaluwarsa');
        }

        return view('auth/reset', [
            'title' => 'Buat Kata Sandi Baru — TIKETIN',
            'token' => $token,
            'email' => $user['email'],
        ]);
    }

    public function processResetPassword(string $token)
    {
        $rules = [
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $user  = $model
            ->where('reset_token', $token)
            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
            ->first();

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Token tidak sah atau kedaluwarsa');
        }

        $model->update($user['id'], [
            'password'         => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'reset_token'      => null,
            'reset_expires_at' => null,
        ]);

        (new ActivityLogService())->log((int) $user['id'], 'auth.reset_password', 'Kata sandi berhasil diperbarui');

        return redirect()->to('/login')->with('success', 'Kata sandi baru berhasil disimpan, silakan masuk');
    }

    public function logout()
    {
        $userId = session()->get('user_id');
        if ($userId) {
            (new ActivityLogService())->log((int) $userId, 'auth.logout', 'Pengguna keluar dari sesi');
        }
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda telah keluar dari akun');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'super_admin', 'event_organizer' => redirect()->to('/admin/dashboard'),
            'ticket_officer'                 => redirect()->to('/admin/checkin'),
            default                          => redirect()->to('/customer/dashboard'),
        };
    }
}
