<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor QR Code Real-time - SMK Presensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f1f3f7; font-family: 'Segoe UI', sans-serif; }
        .qr-card { max-width: 450px; background: white; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .countdown-bar { height: 6px; background-color: #0d6efd; width: 100%; transition: width 1s linear; border-radius: 3px; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

    <div class="container text-center">
        <div class="qr-card p-4 p-md-5 mx-auto">
            <h4 class="fw-bold mb-1 text-dark">Scan QR Code Kehadiran</h4>
            <p class="text-muted small mb-4">Silakan arahkan kamera HP Anda ke kode QR di bawah ini</p>
            
            <div class="p-3 bg-white border rounded-3 d-inline-block shadow-sm mb-4">
                <img id="gambarQr" src="<?= base_url('admin/get-raw-qr') ?>" alt="Menyiapkan QR Code..." style="width: 280px; height: 280px; object-fit: contain;">
            </div>

            <div class="progress mb-2" style="height: 6px;">
                <div id="progressBar" class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
            </div>
            <div class="d-flex align-items-center justify-content-center text-muted small">
                <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                <span>Kode diperbarui secara otomatis dalam <b id="timerTeks">10</b> detik</span>
            </div>
        </div>
        <p class="text-muted mt-4 small">Sistem Anti-Cheat Absensi Digital © <?= date('Y') ?></p>
    </div>

    <script>
        const qrElement = document.getElementById('gambarQr');
        const progressBar = document.getElementById('progressBar');
        const timerTeks = document.getElementById('timerTeks');
        const rawQrUrl = "<?= base_url('admin/get-raw-qr') ?>";
        
        let timeLeft = 10;

        function updateSistemQr() {
            timeLeft--;
            timerTeks.innerText = timeLeft;
            
            // Update visual progress bar menyusut
            progressBar.style.width = (timeLeft * 10) + '%';

            if (timeLeft <= 0) {
                // 1. Ambil gambar QR baru dari server dengan menyisipkan milidetik unix unik (mencegah cache browser)
                const antiCacheToken = new Date().getTime();
                qrElement.src = rawQrUrl + '?v=' + antiCacheToken;
                
                // 2. Reset hitungan mundur kembali ke 10 detik
                timeLeft = 10;
                progressBar.style.width = '100%';
            }
        }

        // Jalankan fungsi hitung mundur & reload gambar setiap 1 detik (1000ms)
        setInterval(updateSistemQr, 1000);
    </script>
</body>
</html>