<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Laporan Bulanan - SMK Presensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background-color: #212529; color: white; position: fixed; width: 240px; padding-top: 20px; }
        .sidebar a { color: rgba(255,255,255,0.75); text-decoration: none; padding: 12px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { color: white; background-color: #0d6efd; font-weight: 500; }
        .main-content { margin-left: 240px; padding: 30px; }
        .warning-badge { font-size: 11px; font-weight: bold; padding: 3px 8px; border-radius: 12px; }
    </style>
</head>
<body>

    <!-- SIDEBAR MENU -->
   <div class="sidebar">
        <h4 class="text-center mb-4 font-monospace">SMK PRESENSI</h4>
        <a href="<?= base_url('admin/dashboard') ?>" class="active">📊 Dashboard</a>
        <a href="<?= base_url('admin/siswa') ?>">👥 Data Siswa</a>
        <a href="<?= base_url('admin/qr-realtime-monitor') ?>" target="_blank">🔄 QR Real-time</a>
        <a href="<?= base_url('admin/laporan') ?>">📅 Rekap Laporan</a>
        <a href="<?= base_url('admin/input-ketidakhadiran') ?>">📝 Input Izin/Sakit</a>
        <a href="<?= base_url('absensi/scan') ?>" target="_blank">📷 Buka Kamera Scanner</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="card p-4 border-0 shadow-sm rounded-3 mb-4">
            <h3 class="fw-bold mb-3">Rekapitulasi Presensi Bulanan</h3>
            
            <!-- FORM FILTER BULAN & TAHUN -->
            <form method="GET" action="<?= base_url('admin/laporan') ?>" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="bulan" class="form-select">
                        <?php
                        $nama_bulan = [
                            '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni',
                            '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktber', '11'=>'November', '12'=>'Desember'
                        ];
                        foreach($nama_bulan as $key => $val): ?>
                            <option value="<?= $key ?>" <?= $bulan_pilih == $key ? 'selected' : '' ?>><?= $val ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tahun" class="form-select">
                        <?php for($i = date('Y'); $i >= date('Y')-2; $i--): ?>
                            <option value="<?= $i ?>" <?= $tahun_pilih == $i ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">🔍 Filter Laporan</button>
                </div>
            </form>
        </div>

        <!-- TRAFIK KEHADIRAN BULANAN (GRAFIK) -->
        <div class="card p-4 border-0 shadow-sm rounded-3 mb-4">
            <h5 class="fw-bold mb-3">Trafik Kehadiran Siswa (Hadir Harian)</h5>
            <canvas id="chartTrafikBulanan" style="max-height: 250px;"></canvas>
        </div>

        <!-- TABEL REKAPAN ABSENSI -->
        <div class="card p-4 border-0 shadow-sm rounded-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Daftar Akumulasi Kehadiran Siswa</h5>
                <span class="badge bg-danger">* Merah = Alfa Lebih dari 3 Kali</span>
            </div>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th class="table-success" width="10%">Hadir</th>
                            <th class="table-warning" width="10%">Izin</th>
                            <th class="table-info" width="10%">Sakit</th>
                            <th class="table-danger" width="10%">Alfa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($rekap_siswa as $row): 
                            // LOGIKA: Jika alfa lebih dari 3 kali, beri kelas 'table-danger' (background merah lembut)
                            $is_warning = ($row['total_alfa'] > 3) ? 'table-danger text-danger fw-bold' : '';
                        ?>
                        <tr class="<?= $is_warning ?>">
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="font-monospace text-center"><?= $row['nis'] ?></td>
                            <td>
                                <?= $row['nama'] ?>
                                <?php if($row['total_alfa'] > 3): ?>
                                    <span class="badge bg-danger warning-badge ms-2">⚠️ SP-1 (Alfa > 3)</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?= $row['kelas'] ?></td>
                            <td class="text-center"><?= $row['total_hadir'] ?? 0 ?></td>
                            <td class="text-center"><?= $row['total_izin'] ?? 0 ?></td>
                            <td class="text-center"><?= $row['total_sakit'] ?? 0 ?></td>
                            <td class="text-center bg-opacity-25"><?= $row['total_alfa'] ?? 0 ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- SCRIPT RENDER GRAFIK TRAFIK -->
    <script>
        const ctxLaporan = document.getElementById('chartTrafikBulanan').getContext('2d');
        
        const tanggalLabels = [
            <?php foreach($trafik_bulanan as $t) { echo "'" . date('d/m', strtotime($t['tanggal'])) . "',"; } ?>
        ];
        const dataJumlahHadir = [
            <?php foreach($trafik_bulanan as $t) { echo $t['jumlah_hadir'] . ","; } ?>
        ];

        new Chart(ctxLaporan, {
            type: 'bar', // Tipe Bar Chart untuk melihat naik-turun trafik harian siswa
            data: {
                labels: tanggalLabels,
                datasets: [{
                    label: 'Jumlah Siswa Hadir',
                    data: dataJumlahHadir,
                    backgroundColor: '#198754', // Warna hijau indikator kehadiran sukses
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    </script>
</body>
</html>