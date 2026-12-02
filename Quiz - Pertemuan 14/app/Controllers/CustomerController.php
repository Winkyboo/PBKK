<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;
use App\Services\BookingService;

class CustomerController extends BaseController
{
    public function index()
    {
        (new BookingService())->expireOverdueBookings();

        $userId   = (int) session()->get('user_id');
        $bookings = (new BookingModel())->getCustomerBookings($userId);
        $tickets  = (new ETicketModel())->getByCustomer($userId);

        $paidCount    = count(array_filter($bookings, static fn($b) => $b['status'] === 'Paid'));
        $pendingCount = count(array_filter($bookings, static fn($b) => $b['status'] === 'Pending'));
        $validTickets = count(array_filter($tickets, static fn($t) => $t['status'] === 'Valid'));

        return view('customer/dashboard', [
            'title'        => 'Dashboard Pelanggan — TIKETIN',
            'bookings'     => array_slice($bookings, 0, 5),
            'tickets'      => array_slice($tickets, 0, 4),
            'paidCount'    => $paidCount,
            'pendingCount' => $pendingCount,
            'validTickets' => $validTickets,
            'totalSpent'   => array_sum(array_map(static fn($b) => $b['status'] === 'Paid' ? (float) $b['total_amount'] : 0, $bookings)),
        ]);
    }

    public function profile()
    {
        $userId = (int) session()->get('user_id');
        $user   = (new UserModel())->findWithRole($userId);
        $logs   = (new ActivityLogModel())->getRecentByUser($userId, 12);

        return view('customer/profile', [
            'title' => 'Profil Saya — TIKETIN',
            'user'  => $user,
            'logs'  => $logs,
        ]);
    }

    public function updateProfile()
    {
        $userId = (int) session()->get('user_id');
        $rules  = [
            'name'  => 'required|min_length[3]|max_length[120]',
            'phone' => 'permit_empty|max_length[30]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        (new UserModel())->update($userId, [
            'name'  => $name,
            'phone' => trim((string) $this->request->getPost('phone')),
        ]);

        session()->set('user_name', $name);
        (new ActivityLogService())->log($userId, 'profile.update', 'Memperbarui data profil pengguna');

        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }

    public function changePassword()
    {
        $userId = (int) session()->get('user_id');
        $rules  = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $user  = $model->find($userId);

        if (!$user || !password_verify((string) $this->request->getPost('current_password'), $user['password'])) {
            return redirect()->back()->with('error', 'Kata sandi saat ini tidak sesuai');
        }

        $model->update($userId, [
            'password' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_BCRYPT),
        ]);

        (new ActivityLogService())->log($userId, 'profile.password', 'Mengubah kata sandi akun');

        return redirect()->back()->with('success', 'Kata sandi berhasil diperbarui');
    }
}
