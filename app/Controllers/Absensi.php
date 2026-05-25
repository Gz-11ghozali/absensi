<?php

namespace App\Controllers;

use App\Models\AbsensiModel;
use App\Models\SiswaModel;

class Absensi extends BaseController
{
    public function scan()
    {
        return view('absensi/scan');
    }

    public function proses_absen()
    {
        $nis = $this->request->getPost('nis');
        $db = \Config\Database::connect();

        $siswa = $db->table('siswa')
            ->where('nis', $nis)
            ->get()
            ->getRow();

        if (!$siswa) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Siswa tidak terdaftar!'
            ]);
        }

        $tanggal_sekarang = date('Y-m-d');
        $jam_sekarang = date('H:i:s');

        $cekAbsen = $db->table('absensi')
            ->where('nis', $nis)
            ->where('tanggal', $tanggal_sekarang)
            ->get()
            ->getRow();

        if (!$cekAbsen) {

            $db->table('absensi')->insert([
                'nis' => $nis,
                'tanggal' => $tanggal_sekarang,
                'jam_masuk' => $jam_sekarang,
                'status' => 'Hadir'
            ]);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => $siswa->nama . ' berhasil absen MASUK.'
            ]);
        }

        if ($cekAbsen->jam_pulang == null) {

            $db->table('absensi')
                ->where('nis', $nis)
                ->where('tanggal', $tanggal_sekarang)
                ->update([
                    'jam_pulang' => $jam_sekarang
                ]);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => $siswa->nama . ' berhasil absen PULANG.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => $siswa->nama . ' sudah melakukan absen masuk dan pulang hari ini.'
        ]);
    }
}