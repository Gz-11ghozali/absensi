<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Absensi::scan');
$routes->group('admin', function($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('siswa', 'AdminController::index');
    $routes->get('laporan', 'AdminController::laporan');
    
    // PEMBARUAN RUTE MONITOR QR REAL-TIME
    $routes->get('qr-realtime-monitor', 'AdminController::qrRealtimeMonitor');
    $routes->get('get-raw-qr', 'AdminController::getRawQr');
});
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {

    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('siswa', 'Admin\Siswa::index');
    $routes->get('qr', 'QrController::index');

});
$routes->group('siswa', ['filter' => 'auth:siswa'], function($routes) {

    $routes->get('dashboard', 'SiswaController::index');
});
// Rute untuk Scanner tetap diakses di pos satpam/gerbang
$routes->get('absensi/scan', 'Absensi::scan');
$routes->post('absensi/proses_absen', 'Absensi::proses_absen');

// Rute khusus Admin (Backend & Cetak)
$routes->get('admin/dashboard', 'AdminController::dashboard');

$routes->get('admin/siswa', 'AdminController::index');
$routes->get('admin/siswa/cetak_kartu/(:any)', 'AdminController::cetak_kartu/$1');
$routes->get('admin/siswa/generate_qr/(:any)', 'AdminController::generate_qr/$1');

$routes->get('admin/laporan', 'AdminController::laporan');

$routes->get('admin/input-ketidakhadiran', 'AdminController::inputKetidakhadiran');
$routes->post('admin/simpan-ketidakhadiran', 'AdminController::simpanKetidakhadiran');

$routes->get('admin', 'AdminController::dashboard');
$routes->get('admin/qr-realtime', 'QrController::index');
$routes->get('admin/qr-token', 'QrController::generate');
$routes->get('admin/dashboard', 'AdminController::dashboard');

$routes->get('admin/siswa', 'AdminController::index');

$routes->get('admin/qr', 'QrController::index');