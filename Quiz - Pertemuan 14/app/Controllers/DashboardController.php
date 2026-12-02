<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\UserModel;
use App\Services\BookingService;
use App\Services\ReportService;

class DashboardController extends BaseController
{
    public function admin()
    {
        (new BookingService())->expireOverdueBookings();

        $role   = (string) session()->get('user_role');
        $userId = (int) session()->get('user_id');

        if ($role === 'ticket_officer') {
            return redirect()->to('/admin/checkin');
        }

        $metrics = (new ReportService())->getDashboardMetrics($role, $userId);

        return view('admin/dashboard', [
            'title'   => ($role === 'super_admin' ? 'Dashboard Admin' : 'Dashboard Organizer') . ' — TIKETIN',
            'metrics' => $metrics,
            'role'    => $role,
        ]);
    }

    public function settings()
    {
        $userId = (int) session()->get('user_id');
        $role   = (string) session()->get('user_role');
        $user   = (new UserModel())->findWithRole($userId);
        $logs   = $role === 'super_admin'
            ? (new ActivityLogModel())->getRecentAll(25)
            : (new ActivityLogModel())->getRecentByUser($userId, 20);

        return view('admin/settings', [
            'title' => 'Pengaturan & Audit Log — TIKETIN',
            'user'  => $user,
            'logs'  => $logs,
        ]);
    }
}
