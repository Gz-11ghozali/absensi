<?php
namespace App\Controllers;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class Siswa extends BaseController {
    
    public function generate_qr($nis) {
        // Data yang dimasukkan ke dalam QR Code (sebaiknya NIS)
        $writer = new PngWriter();
        $qrCode = QrCode::create($nis)
            ->setEncoding(new Encoding('UTF-8'))
            ->setSize(300)
            ->setMargin(10)
            ->setForegroundColor(new Color(0, 0, 0))
            ->setBackgroundColor(new Color(255, 255, 255));

        $result = $writer->write($qrCode);
        
        // Output langsung sebagai image PNG
        header('Content-Type: '.$result->getMimeType());
        echo $result->getString();
    }
}