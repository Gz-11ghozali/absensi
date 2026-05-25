<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Absensi SMK QR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background-color: #212529; color: white; position: fixed; width: 240px; padding-top: 20px; }
        .sidebar a { color: rgba(255,255,255,0.75); text-decoration: none; padding: 12px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { color: white; background-color: #0d6efd; font-weight: 500; }
        .main-content { margin-left: 240px; padding: 30px; }
        .card-stat { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4 class="text-center mb-4 font-monospace">SMK PRESENSI</h4>
        <a href="<?= base_url('admin/dashboard') ?>" class="active">📊 Dashboard</a>
        <a href="<?= base_url('admin/siswa') ?>">👥 Data Siswa</a>
        <a href="<?= base_url('admin/qr-realtime-monitor') ?>" target="_blank">🔄 QR Real-time</a>
        <a href="<?= base_url('admin/laporan') ?>">📅 Rekap Laporan</a>
        <a href="<?= base_url('admin/input-ketidakhadiran') ?>">📝 Input Izin/Sakit</a>
        <a href="<?= base_url('absensi/scan') ?>" target="_blank">📷 Buka Kamera Scanner</a>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0">Dashboard Ringkasan Admin</h2>
                <p class="text-muted">Status rekam kehadiran SMK per hari ini: <strong><?= date('d M Y') ?></strong></p>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card card-stat bg-primary text-white p-3">
                    <small class="text-uppercase fw-bold opacity-75">Total Siswa Aktif</small>
                    <h2 class="fw-bold mb-0 mt-2"><?= $total_siswa ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat bg-success text-white p-3">
                    <small class="text-uppercase fw-bold opacity-75">Siswa Hadir</small>
                    <h2 class="fw-bold mb-0 mt-2"><?= $hadir_hari_ini ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat bg-warning text-dark p-3">
                    <small class="text-uppercase fw-bold opacity-75">Izin & Sakit</small>
                    <h2 class="fw-bold mb-0 mt-2"><?= $izin_hari_ini + $sakit_hari_ini ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat bg-danger text-white p-3">
                    <small class="text-uppercase fw-bold opacity-75">Tanpa Keterangan / Alfa</small>
                    <h2 class="fw-bold mb-0 mt-2"><?= $alfa_hari_ini ?></h2>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card p-4 border-0 shadow-sm rounded-3">
                    <h5 class="fw-bold mb-3">Tren Kehadiran (7 Hari Terakhir)</h5>
                    <canvas id="chartKehadiran" style="max-height: 280px;"></canvas>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card p-4 border-0 shadow-sm rounded-3">
                    <h5 class="fw-bold mb-3">5 Aktivitas Scan Terkini</h5>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr class="text-muted small">
                                    <th>Nama Siswa / Kelas</th>
                                    <th>Jam Scan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($log_terakhir)): ?>
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted small">Belum ada aktivitas perekaman hari ini.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($log_terakhir as $log): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold small"><?= $log['nama'] ?></div>
                                            <div class="text-muted" style="font-size: 11px;"><?= $log['kelas'] ?></div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border font-monospace"><?= date('H:i', strtotime($log['jam_masuk'])) ?> WIB</span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('chartKehadiran').getContext('2d');
        
        const labelTanggal = [
            <?php foreach($grafik_data as $g) { echo "'" . date('d/m', strtotime($g['tanggal'])) . "',"; } ?>
        ];
        const dataHadir = [
            <?php foreach($grafik_data as $g) { echo $g['jumlah_hadir'] . ","; } ?>
        ];

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labelTanggal,
                datasets: [{
                    label: 'Siswa Hadir',
                    data: dataHadir,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    fill: true,
                    tension: 0.3,
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    </script>
</body>
</html>