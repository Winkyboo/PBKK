<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman tersebut');
        }

        // Ensure account is still active
        $user = (new UserModel())->find((int) $session->get('user_id'));
        if (!$user || $user['status'] !== 'active') {
            $session->destroy();
            return redirect()->to('/login')->with('error', 'Akun Anda tidak aktif atau tidak ditemukan');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
