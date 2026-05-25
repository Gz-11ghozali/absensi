<?php

namespace App\Controllers;

class QrController extends BaseController
{
    public function index()
    {
        return view('admin/qr_realtime');
    }

    public function generate()
    {
        // token sederhana (bisa kamu upgrade nanti pakai hash/time)
        $token = md5(time());

        return $this->response->setJSON([
            'token' => $token
        ]);
    }
}