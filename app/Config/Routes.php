<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---- Publik (tanpa login)
$routes->get('/', 'Auth::login');
$routes->match(['GET', 'POST'], 'login', 'Auth::login');
$routes->post('logout', 'Auth::logout');
$routes->match(['GET', 'POST'], 'cek-tilang', 'PublicCek::index');

// ---- Khusus ADMIN (hapus data dan kelola pengguna)
$routes->group('', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->post('tilang/hapus/(:num)', 'Tilang::hapus/$1');

    // kelola kamera (daftar & simulasi tetap untuk semua pengguna)
    $routes->get('kamera/tambah', 'Kamera::tambah');
    $routes->post('kamera/simpan', 'Kamera::simpan');
    $routes->get('kamera/edit/(:num)', 'Kamera::edit/$1');
    $routes->post('kamera/update/(:num)', 'Kamera::update/$1');
    $routes->post('kamera/status/(:num)', 'Kamera::status/$1');
    $routes->post('kamera/hapus/(:num)', 'Kamera::hapus/$1');

    $routes->get('pengguna', 'Pengguna::index');
    $routes->post('pengguna/simpan', 'Pengguna::simpan');
    $routes->get('pengguna/ubah/(:num)', 'Pengguna::ubah/$1');
    $routes->post('pengguna/update/(:num)', 'Pengguna::update/$1');
    $routes->post('pengguna/hapus/(:num)', 'Pengguna::hapus/$1');
});

// ---- Semua pengguna yang sudah login (admin & petugas)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('profil', 'Profil::index');
    $routes->post('profil', 'Profil::update');

    $routes->get('tilang', 'Tilang::index');
    $routes->get('tilang/tambah', 'Tilang::tambah');
    $routes->post('tilang/simpan', 'Tilang::simpan');
    $routes->get('tilang/detail/(:num)', 'Tilang::detail/$1');
    $routes->get('tilang/cetak/(:num)', 'Tilang::cetak/$1');
    $routes->get('tilang/edit/(:num)', 'Tilang::edit/$1');
    $routes->post('tilang/update/(:num)', 'Tilang::update/$1');
    $routes->post('tilang/status/(:num)', 'Tilang::status/$1');
    $routes->get('bukti/(:segment)', 'Tilang::bukti/$1');

    $routes->get('kamera', 'Kamera::index');
    $routes->post('kamera/simulasi/(:segment)', 'Kamera::simulasi/$1');

    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/csv', 'Laporan::csv');
});
