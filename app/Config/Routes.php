<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AuthController::login');
$routes->get('/login', 'AuthController::login');
$routes->post('/login/proses', 'AuthController::prosesLogin');
$routes->get('/logout', 'AuthController::logout');

// Admin Routes
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    
    $routes->get('kategori', 'Admin\KategoriController::index');
    $routes->post('kategori', 'Admin\KategoriController::store');
    $routes->post('kategori/delete/(:num)', 'Admin\KategoriController::delete/$1');

    $routes->get('produk', 'Admin\ProdukController::index');
    $routes->get('produk/create', 'Admin\ProdukController::create');
    $routes->post('produk', 'Admin\ProdukController::store');
    $routes->get('produk/edit/(:num)', 'Admin\ProdukController::edit/$1');
    $routes->post('produk/update/(:num)', 'Admin\ProdukController::update/$1');
    $routes->post('produk/delete/(:num)', 'Admin\ProdukController::delete/$1');

    $routes->get('pesanan', 'Admin\PesananController::index');
    $routes->post('pesanan/update-status/(:num)', 'Admin\PesananController::updateStatus/$1');
    
    // -> TAMBAHKAN BARIS INI UNTUK MENGATASI ERROR 404 HAPUS PESANAN <-
    $routes->post('pesanan/delete/(:num)', 'Admin\PesananController::delete/$1');

    // -> TAMBAHAN UNTUK CETAK STRUK PESANAN <-
    $routes->get('pesanan/struk/(:num)', 'Admin\PesananController::struk/$1');

    $routes->get('laporan', 'Admin\LaporanController::index');
    $routes->get('laporan/cetak', 'Admin\LaporanController::cetak');

    $routes->get('kantin', 'Admin\KantinController::index');
    $routes->post('kantin/update', 'Admin\KantinController::updateSetting');
});

// Siswa Routes
$routes->group('siswa', ['filter' => 'auth:siswa'], function($routes) {
    $routes->get('dashboard', 'Siswa\DashboardController::index');
    
    // Rute Profil Siswa
    $routes->get('profil', 'Siswa\ProfilController::index');
    $routes->post('profil/update', 'Siswa\ProfilController::update');

    $routes->get('cart', 'Siswa\CartController::index');
    $routes->post('cart/add', 'Siswa\CartController::add');
    $routes->get('cart/remove/(:num)', 'Siswa\CartController::remove/$1');
    $routes->post('checkout', 'Siswa\PesananController::checkout');
    $routes->get('riwayat', 'Siswa\PesananController::riwayat');
    $routes->post('pesanan/batal/(:num)', 'Siswa\PesananController::batal/$1');

    // Tambahan Rute Edit Pesanan Siswa
    $routes->get('pesanan/edit/(:num)', 'Siswa\PesananController::edit/$1');
    $routes->post('pesanan/update/(:num)', 'Siswa\PesananController::update/$1');

});
 
// Super Admin Routes
$routes->group('superadmin', ['filter' => 'auth:superadmin'], function($routes) {
    $routes->get('dashboard', 'Superadmin\DashboardController::index');

    $routes->get('users', 'Superadmin\UserController::index');
    $routes->get('users/create', 'Superadmin\UserController::create');
    $routes->post('users', 'Superadmin\UserController::store');
    $routes->get('users/edit/(:num)', 'Superadmin\UserController::edit/$1');
    $routes->post('users/update/(:num)', 'Superadmin\UserController::update/$1');
    $routes->post('users/delete/(:num)', 'Superadmin\UserController::delete/$1');
});