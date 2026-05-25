<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu - <?= $siswa['nama']; ?></title>
    <style>
        body { background-color: #fff; font-family: Arial, sans-serif; }
        .kartu-pelajar {
            width: 360px;
            height: 220px;
            border: 3px double #0056b3;
            border-radius: 8px;
            padding: 15px;
            margin: 30px auto;
            background: #ffffff;
            position: relative;
        }
        .kop-kartu { text-align: center; border-bottom: 2px solid #333; padding-bottom: 6px; margin-bottom: 12px; }
        .kop-kartu h4 { margin: 0; font-size: 14px; color: #0056b3; }
        .kop-kartu p { margin: 2px 0 0 0; font-size: 10px; font-style: italic; }
        .data-siswa { float: left; width: 60%; font-size: 12px; }
        .data-siswa table tr td { padding: 3px 0; vertical-align: top; }
        .qr-box { float: right; width: 35%; text-align: center; }
        .qr-box img { width: 105px; height: 105px; border: 1px solid #ddd; padding: 2px; background: #fff; }
        .footer-text { font-size: 8px; color: #666; text-align: center; margin-top: 8px; clear: both; padding-top: 10px;}
        
        @media print {
            body { margin: 0; }
            .kartu-pelajar { margin: 0; border: 2px solid #000; }
        }
    </style>
</head>
<!-- Otomatis memicu printer driver komputer admin saat halaman dimuat -->
<body onload="window.print(); window.onafterprint = function(){ window.close(); }">

    <div class="kartu-pelajar">
        <div class="kop-kartu">
            <h4>KARTU IDENTITAS ABSENSI DIGITAL</h4>
            <p>SMK NEGERI UTAMA TEKNOLOGI</p>
        </div>
        
        <div class="data-siswa">
            <table>
                <tr><td><b>Nama</b></td><td>:</td><td><?= $siswa['nama']; ?></td></tr>
                <tr><td><b>NIS</b></td><td>:</td><td><?= $siswa['nis']; ?></td></tr>
                <tr><td><b>Kelas</b></td><td>:</td><td><?= $siswa['kelas']; ?></td></tr>
            </table>
        </div>
        
        <div class="qr-box">
            <!-- Admin memanggil fungsi penampil gambar QR Code -->
            <img src="<?= base_url('admin/siswa/generate_qr/' . $siswa['nis']); ?>" alt="QR Code">
            <div style="font-size: 9px; margin-top: 4px; font-weight: bold; color: #333;">SCAN ME</div>
        </div>
        
        <div class="footer-text">
            *Kartu ini digunakan untuk presensi kehadiran harian menggunakan mesin scanner sekolah.
        </div>
    </div>

</body>
</html>