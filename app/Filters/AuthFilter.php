<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        session();

        // kalau belum login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        // FILTER ROLE
        $role = session()->get('role');

        // kalau akses admin tapi bukan admin
        if (in_array('admin', $arguments) && $role != 'admin') {
            return redirect()->to('/unauthorized');
        }

        // kalau akses siswa tapi bukan siswa
        if (in_array('siswa', $arguments) && $role != 'siswa') {
            return redirect()->to('/unauthorized');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak dipakai
    }
}