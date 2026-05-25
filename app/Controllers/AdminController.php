<?php

namespace App\Controllers;

use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class AdminController extends BaseController
{
    // Dashboard Admin
    public function dashboard()
    {
        $db = \Config\Database::connect();

        $hariIni = date('Y-m-d');

        $total_siswa = $db->table('siswa')->countAllResults();

        $hadir_hari_ini = $db->table('absensi')
            ->where('tanggal', $hariIni)
            ->where('status', 'Hadir')
            ->countAllResults();

        $izin_hari_ini = $db->table('absensi')
            ->where('tanggal', $hariIni)
            ->where('status', 'Izin')
            ->countAllResults();

        $sakit_hari_ini = $db->table('absensi')
            ->where('tanggal', $hariIni)
            ->where('status', 'Sakit')
            ->countAllResults();

        $alfa_hari_ini = max(
            0,
            $total_siswa - ($hadir_hari_ini + $izin_hari_ini + $sakit_hari_ini)
        );

        // 🔥 FIX: log terakhir (HAPUS jam_masuk, pakai jam saja)
        $log_terakhir = $db->table('absensi')
            ->select('siswa.nama, siswa.kelas, absensi.jam')
            ->join('siswa', 'siswa.nis = absensi.nis')
            ->where('absensi.tanggal', $hariIni)
            ->orderBy('absensi.id', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // Data grafik 7 hari terakhir
        $grafik_data = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = date('Y-m-d', strtotime("-{$i} days"));

            $jumlah_hadir = $db->table('absensi')
                ->where('tanggal', $tanggal)
                ->where('status', 'Hadir')
                ->countAllResults();

            $grafik_data[] = [
                'tanggal' => $tanggal,
                'jumlah_hadir' => $jumlah_hadir
            ];
        }

        $data = [
            'total_siswa'    => $total_siswa,
            'hadir_hari_ini' => $hadir_hari_ini,
            'izin_hari_ini'  => $izin_hari_ini,
            'sakit_hari_ini' => $sakit_hari_ini,
            'alfa_hari_ini'  => $alfa_hari_ini,
            'log_terakhir'  => $log_terakhir,
            'grafik_data'   => $grafik_data
        ];

        return view('admin/dashboard', $data);
    }

    // Data Siswa (Halaman Kelola Data Utama)
    public function index()
    {
        $db = \Config\Database::connect();

        $data['daftar_siswa'] = $db->table('siswa')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/daftar_siswa', $data);
    }

    // Fungsi Simpan Data Siswa Baru dari Form Modal
    public function simpan()
    {
        $db = \Config\Database::connect();
        
        $nis   = $this->request->getPost('nis');
        $nama  = $this->request->getPost('nama');
        $kelas = $this->request->getPost('kelas');

        // Validasi: Cek apakah NIS sudah ada di database
        $cek_nis = $db->table('siswa')->getWhere(['nis' => $nis])->getRow();
        if ($cek_nis) {
            return redirect()->back()->with('error', 'Gagal! NIS ' . $nis . ' sudah terdaftar.');
        }

        $db->table('siswa')->insert([
            'nis'   => $nis,
            'nama'  => $nama,
            'kelas' => $kelas
        ]);

        return redirect()->to(base_url('admin/siswa'))->with('success', 'Data siswa baru berhasil disimpan!');
    }

    // Fungsi Hapus Data Siswa
    public function hapus($nis)
    {
        $db = \Config\Database::connect();
        
        // Hapus biodata siswa
        $db->table('siswa')->where('nis', $nis)->delete();
        // Hapus juga riwayat absensi terkait siswa tersebut
        $db->table('absensi')->where('nis', $nis)->delete();

        return redirect()->to(base_url('admin/siswa'))->with('success', 'Data siswa berhasil dihapus.');
    }

    // Cetak Kartu QR Siswa (Tetap dipertahankan jika dibutuhkan)
    public function cetak_kartu($nis)
    {
        $db = \Config\Database::connect();

        $data['siswa'] = $db->table('siswa')
            ->where('nis', $nis)
            ->get()
            ->getRowArray();

        return view('admin/cetak_kartu', $data);
    }

    // Menampilkan Halaman View Monitor QR Code Interaktif
    public function qrRealtimeMonitor()
    {
        return view('admin/qr_realtime');
    }

   // Menghasilkan File Gambar PNG QR Code yang Berubah Tiap 10 Detik
    public function getRawQr()
    {
        // Token berbasis basis waktu UNIX menit berjalan dibagi 10 detik
        $interval_waktu = floor(time() / 10);
        $token_rahasia  = "SMK_ABSENSI_TOKEN_" . $interval_waktu;

        // Memicu API Generator QR Code gratis yang cepat dan stabil
        $apiUrl = "https://quickchart.io/qr?text=" . urlencode($token_rahasia) . "&size=300&margin=1";
        
        // Ambil data gambar biner dari API eksternal
        $gambar_qr = file_get_contents($apiUrl);

        if ($gambar_qr === false) {
            // Jika QuickChart down, gunakan fallback ke Google Charts API
            $googleUrl = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=" . urlencode($token_rahasia);
            $gambar_qr = file_get_contents($googleUrl);
        }

        // Kirim response dalam wujud gambar biner asli ke view browser
        return $this->response
                    ->setHeader('Content-Type', 'image/png')
                    ->setBody($gambar_qr);
    }

    // Mengarahkan Fungsi Lama ke Halaman Utama Data Siswa
    public function generate_qr($nis)
    {
        return redirect()->to(base_url('admin/siswa'));
    }

  // Laporan Absensi
    public function laporan()
    {
        $db = \Config\Database::connect();

        // 1. Ambil bulan & tahun yang dipilih dari filter, atau default ke bulan/tahun saat ini
        $bulan_pilih = $this->request->getGet('bulan') ?? date('m');
        $tahun_pilih = $this->request->getGet('tahun') ?? date('Y');

        // 2. Ambil data log absensi mentah berdasarkan bulan dan tahun untuk tabel riwayat
         $data['laporan'] = $db->table('absensi')
            ->join('siswa', 'siswa.nis = absensi.nis')
            ->orderBy('tanggal', 'DESC')
            ->get()
            ->getResultArray();
        // 3. GENERATE $rekap_siswa: Hitung total H, I, S, A per anak
        $semua_siswa = $db->table('siswa')->orderBy('nama', 'ASC')->get()->getResultArray();
        $rekap_siswa = [];

        foreach ($semua_siswa as $siswa) {
            $hadir = $db->table('absensi')
                ->where(['nis' => $siswa['nis'], 'MONTH(tanggal)' => $bulan_pilih, 'YEAR(tanggal)' => $tahun_pilih, 'status' => 'Hadir'])
                ->countAllResults();

            $izin = $db->table('absensi')
                ->where(['nis' => $siswa['nis'], 'MONTH(tanggal)' => $bulan_pilih, 'YEAR(tanggal)' => $tahun_pilih, 'status' => 'Izin'])
                ->countAllResults();

            $sakit = $db->table('absensi')
                ->where(['nis' => $siswa['nis'], 'MONTH(tanggal)' => $bulan_pilih, 'YEAR(tanggal)' => $tahun_pilih, 'status' => 'Sakit'])
                ->countAllResults();

            $total_log_hari = $db->table('absensi')
                ->where(['MONTH(tanggal)' => $bulan_pilih, 'YEAR(tanggal)' => $tahun_pilih])
                ->groupBy('tanggal')
                ->get();
            
            $total_log_hari = max(1, $total_log_hari); 
            $alfa = max(0, $total_log_hari - ($hadir + $izin + $sakit));

            $rekap_siswa[] = [
                'nis'   => $siswa['nis'],
                'nama'  => $siswa['nama'],
                'kelas' => $siswa['kelas'],
                'hadir' => $hadir,
                'izin'  => $izin,
                'sakit' => $sakit,
                'alfa'  => $alfa
            ];
        }

        // 4. FIX ERROR: GENERATE $trafik_bulanan (Statistik kehadiran per tanggal di bulan terpilih)
        // Ini digunakan untuk menyuplai data ke Grafik Chart.js di halaman laporan
        $log_tanggal = $db->table('absensi')
            ->select('tanggal')
            ->where('MONTH(tanggal)', $bulan_pilih)
            ->where('YEAR(tanggal)', $tahun_pilih)
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'ASC')
            ->get()
            ->getResultArray();

        $trafik_bulanan = [];
        foreach ($log_tanggal as $lt) {
            $jumlah_hadir_tanggal = $db->table('absensi')
                ->where('tanggal', $lt['tanggal'])
                ->where('status', 'Hadir')
                ->countAllResults();

            $trafik_bulanan[] = [
                'tanggal' => $lt['tanggal'],
                'jumlah_hadir' => $jumlah_hadir_tanggal
            ];
        }

        // Jika bulan ini benar-benar masih kosong baru/belum ada absen sama sekali
        if (empty($trafik_bulanan)) {
            $trafik_bulanan[] = ['tanggal' => date('Y-m-d'), 'jumlah_hadir' => 0];
        }

        // 5. Kirim semua variabel ke view agar aman terkendali
        $data['rekap_siswa']    = $rekap_siswa;
        $data['trafik_bulanan'] = $trafik_bulanan; // <--- Menghilangkan Error $trafik_bulanan
        $data['bulan_pilih']    = $bulan_pilih;
        $data['tahun_pilih']    = $tahun_pilih;

        // 6. Opsi list dropdown filter
        $data['tahun_list']  = [date('Y'), date('Y', strtotime('-1 year')), date('Y', strtotime('-2 years'))];
        $data['bulan_list']  = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        return view('admin/laporan_bulanan', $data);
    }

    // Form Input Izin / Sakit
    public function inputKetidakhadiran()
    {
        $db = \Config\Database::connect();

       $data['daftar_siswa'] = $db->table('siswa')
        ->where('role', 'siswa')
        ->orderBy('nama', 'ASC')
        ->get()
        ->getResultArray();

        return view('admin/input_ketidakhadiran', $data);
    }

    // Simpan Izin / Sakit
    public function simpanKetidakhadiran()
    {
        $db = \Config\Database::connect();

        $nis     = $this->request->getPost('nis');
        $tanggal = $this->request->getPost('tanggal');
        $status  = $this->request->getPost('status');

        $cek = $db->table('absensi')->getWhere([
            'nis' => $nis,
            'tanggal' => $tanggal
        ])->getRow();

        if ($cek) {

            $db->table('absensi')
                ->where([
                    'nis' => $nis,
                    'tanggal' => $tanggal
                ])
                ->update([
                    'status' => $status,
                    'jam_masuk' => null,
                    'jam_pulang' => null
                ]);

        } else {

            $db->table('absensi')->insert([
                'nis' => $nis,
                'tanggal' => $tanggal,
                'status' => $status
            ]);
        }

        return redirect()->to(base_url('admin/laporan'))
            ->with('success', 'Data ketidakhadiran berhasil disimpan!');
    }
}