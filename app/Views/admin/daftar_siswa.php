<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Kelola Data & QR Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; }
        .container-box { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #007BFF; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #007BFF; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .btn-print { padding: 6px 12px; background-color: #28a745; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold; border: none; }
        .btn-print:hover { background-color: #218838; color: white; }
        .btn-delete { padding: 6px 12px; background-color: #dc3545; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold; border: none; }
        .btn-delete:hover { background-color: #bd2130; color: white; }
    </style>
</head>
<body>

<div class="container-box mt-4">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2>Panel Admin: Manajemen Data & QR Code Siswa</h2>
            <p class="mb-0 text-muted">Kelola profil siswa aktif SMK dan cetak kartu absensi fisik berbasis QR dinamis.</p>
        </div>
        <button type="button" class="btn btn-primary fw-bold px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
            ➕ Tambah Siswa Baru
        </button>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">NIS (Nomor Induk)</th>
                <th style="width: 35%;">Nama Lengkap</th>
                <th style="width: 20%;">Kelas / Jurusan</th>
                <th style="width: 20%; text-align: center;">Aksi Kebutuhan Admin</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftar_siswa)) : ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data siswa. Silakan klik tombol Tambah Siswa Baru.</td>
                </tr>
            <?php else : ?>
                <?php $no = 1; foreach ($daftar_siswa as $s) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= $s['nis']; ?></strong></td>
                    <td><?= $s['nama']; ?></td>
                    <td><?= $s['kelas']; ?></td>
                    <td style="text-align: center;">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="<?= base_url('admin/siswa/hapus/' . $s['nis']); ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')" class="btn-delete">🗑️ Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalTambahSiswa" tabindex="-1" aria-labelledby="modalTambahSiswaLabel" aria-hidden="true">
    <div class="modal-content modal-dialog modal-dialog-centered" style="max-width: 500px; border-radius: 8px;">
        <div class="modal-header bg-primary text-white">
            <h5 class="modal-title fw-bold" id="modalTambahSiswaLabel">Form Input Data Siswa Baru</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?= base_url('admin/siswa/simpan'); ?>" method="POST">
            <?= csrf_field(); ?>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label for="nis" class="form-label fw-semibold">NIS (Nomor Induk Siswa)</label>
                    <input type="text" class="form-control" id="nis" name="nis" placeholder="Contoh: 24001" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Lengkap Siswa</label>
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: Ahmad Fauzi" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="kelas" class="form-label fw-semibold">Kelas / Jurusan</label>
                    <input type="text" class="form-control" id="kelas" name="kelas" placeholder="Contoh: XII-RPL-1" required autocomplete="off">
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-with-dismiss="modal" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-bold px-4">💾 Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>