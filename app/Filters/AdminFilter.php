<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek apakah sudah login
        if (!session()->get('user_id')) {
            return redirect()->to('/');
        }

        // Cek apakah role-nya admin
        if (session()->get('role') !== 'admin') {
            // Jika bukan admin tapi mencoba akses halaman admin, lempar ke home user
            return redirect()->to('/user/home');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}