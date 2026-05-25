<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Ketidakhadiran - SMK Presensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background-color: #212529; color: white; position: fixed; width: 240px; padding-top: 20px; }
        .sidebar a { color: rgba(255,255,255,0.75); text-decoration: none; padding: 12px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { color: white; background-color: #0d6efd; font-weight: 500; }
        .main-content { margin-left: 240px; padding: 30px; }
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
        <div class="card p-4 border-0 shadow-sm rounded-3 style-max-width: 600px; margin: auto;">
            <h4 class="fw-bold mb-4">Form Input Izin / Sakit / PKL</h4>
            
            <form action="<?= base_url('admin/simpan-ketidakhadiran') ?>" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Siswa SMK</label>
                    <select name="nis" class="form-select" required>
                        <option value="">-- Cari Nama Siswa --</option>
                        <?php foreach($daftar_siswa as $siswa): ?>
                            <option value="<?= $siswa['nis'] ?>"><?= $siswa['nama'] ?> (Kelas: <?= $siswa['kelas'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Absen</label>
                    <input type="date" name="tanggal" class="form-select" value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alasan / Status</label>
                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="statusIzin" value="Izin" checked>
                            <label class="form-check-input-label" for="statusIzin">✉️ Izin (PKL/Acara)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="statusSakit" value="Sakit">
                            <label class="form-check-input-label" for="statusSakit">🏥 Sakit (Dengan Surat)</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-100">💾 Simpan Status Kehadiran</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>