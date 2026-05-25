<!DOCTYPE html>
<html lang="id">
<head>
    <title>Scanner Absensi SMK</title>
    <!-- Jalur CDN untuk HTML5-QRCode library -->
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div style="text-align: center; margin-top: 50px;">
        <h2>Kamera Scanner Absensi</h2>
        <div id="reader" style="width: 500px; margin: auto;"></div>
        <h3 id="hasil-scan" style="color: blue;">Siap memindai...</h3>
    </div>

    <script>
        function onScanSuccess(decodedText, decodedResult) {
            // decodedText berisi data NIS hasil scan QR Code
            $('#hasil-scan').text("Memproses NIS: " + decodedText);
            
            // Kirim data NIS ke backend menggunakan AJAX
            $.ajax({
                url: "<?= base_url('absensi/proses_absen') ?>",
                type: "POST",
                data: { nis: decodedText },
                dataType: "json",
                success: function(response) {
                    if(response.status == 'success') {
                        alert("Absen berhasil: " + response.message);
                    } else {
                        alert("Gagal: " + response.message);
                    }
                },
                error: function() {
                    alert("Terjadi kesalahan sistem.");
                }
            });
        }

        // Jalankan kamera internal / webcam
        let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</body>
</html>