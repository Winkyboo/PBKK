<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;

class UserController extends BaseController
{
    public function index()
    {
        $search = trim((string) $this->request->getGet('q'));
        $roleId = $this->request->getGet('role_id') ? (int) $this->request->getGet('role_id') : null;

        return view('admin/users/index', [
            'title'      => 'Kelola Pengguna — TIKETIN',
            'users'      => (new UserModel())->getAllWithRoles($search ?: null, $roleId),
            'roles'      => (new RoleModel())->orderBy('id', 'ASC')->findAll(),
            'search'     => $search,
            'activeRole' => $roleId,
        ]);
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[120]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'role_id'  => 'required|is_natural_no_zero',
            'password' => 'required|min_length[6]',
            'status'   => 'required|in_list[active,inactive]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->insert([
            'role_id'  => (int) $this->request->getPost('role_id'),
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'status'   => $this->request->getPost('status'),
        ]);

        (new ActivityLogService())->log((int) session()->get('user_id'), 'user.create', 'Menambahkan pengguna: ' . $this->request->getPost('email'));

        return redirect()->to('/admin/users')->with('success', 'Pengguna baru berhasil ditambahkan');
    }

    public function update(int $id)
    {
        $model = new UserModel();
        $user  = $model->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan');
        }

        $data = [
            'role_id' => (int) $this->request->getPost('role_id'),
            'name'    => trim((string) $this->request->getPost('name')),
            'phone'   => trim((string) $this->request->getPost('phone')),
            'status'  => $this->request->getPost('status'),
        ];

        $newPass = (string) $this->request->getPost('password');
        if ($newPass !== '' && strlen($newPass) >= 6) {
            $data['password'] = password_hash($newPass, PASSWORD_BCRYPT);
        }

        $model->update($id, $data);
        (new ActivityLogService())->log((int) session()->get('user_id'), 'user.update', 'Memperbarui data pengguna #' . $id);

        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diperbarui');
    }

    public function toggleStatus(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri');
        }

        $model = new UserModel();
        $user  = $model->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan');
        }

        $nextStatus = $user['status'] === 'active' ? 'inactive' : 'active';
        $model->update($id, ['status' => $nextStatus]);
        (new ActivityLogService())->log((int) session()->get('user_id'), 'user.status', 'Mengubah status pengguna ' . $user['email'] . ' menjadi ' . $nextStatus);

        return redirect()->back()->with('success', 'Status akun diubah menjadi ' . $nextStatus);
    }

    public function delete(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun sendiri');
        }

        (new UserModel())->delete($id);
        (new ActivityLogService())->log((int) session()->get('user_id'), 'user.delete', 'Menghapus pengguna #' . $id);

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus');
    }
}
