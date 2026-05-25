<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SiswaModel;

class Siswa extends BaseController
{
    public function index()
    {
        $model = new SiswaModel();

        $data = [
            'daftar_siswa' => $model->findAll()
        ];

        return view('admin/siswa', $data);
    }

    public function cetak_kartu($nis)
    {
        return "Cetak kartu QR untuk NIS: " . $nis;
    }
}