<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

    $routes->get('/logoutPelanggan', 'auth\LoginController::logoutPelanggan');
    $routes->get('/logoutAdmin', 'auth\LoginController::logoutAdmin');

// Guest
$routes->group('', ['filter' => 'guest'], function($routes) {

    $routes->get('/', 'LandingController::index');

    $routes->get('/login', 'auth\LoginController::login');
    $routes->post('/login/autentikasi', 'auth\LoginController::autentikasi');

    $routes->get('/register', 'auth\RegisterController::register');
    $routes->post('/register/proses', 'auth\RegisterController::proses');

});

// User
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Halaman Utama
    $routes->get('/index', 'user\IndexController::index');
    
    // Pemesanan
    $routes->get('/pemesanan', 'user\IndexController::pemesanan');
    $routes->post('pemesanan/simpan_orderan', 'user\IndexController::simpan_orderan');
    $routes->post('pemesanan/cek_jam_tersedia', 'user\IndexController::cek_jam_tersedia');
    
    // Transaksi
    $routes->get('transaksi', 'user\IndexController::transaksi');
    $routes->get('transaksi/detail/(:num)', 'user\IndexController::detail_transaksi/$1');
    $routes->post('transaksi/simpan', 'user\IndexController::simpan_transaksi');

    // API Paket Detail untuk USER (AJAX)
    $routes->get('paket/detail/(:num)', 'user\PaketController::detail/$1');
    
    // Ulasan
    $routes->post('ulasan/store', 'user\IndexController::storeUlasan');

});

// Admin
$routes->group('', ['filter' => 'admin'], function($routes) {

    $routes->get('/beranda', 'admin\BerandaController::beranda');

    $routes->get('/data_user', 'admin\UserController::index');
    $routes->post('user/store', 'admin\UserController::store');
    $routes->post('user/update/(:num)', 'admin\UserController::update/$1');
    $routes->delete('user/delete/(:num)', 'admin\UserController::delete/$1');


    $routes->get('paket', 'admin\PaketController::index');
    $routes->post('paket/store', 'admin\PaketController::store');
    $routes->post('paket/update/(:num)', 'admin\PaketController::update/$1');
    $routes->delete('paket/delete/(:num)', 'admin\PaketController::delete/$1');

    $routes->get('detailpaket', 'admin\DetailPaketController::index');
    $routes->post('detailpaket/store', 'admin\DetailPaketController::store');
    $routes->post('detailpaket/update/(:num)', 'admin\DetailPaketController::update/$1');
    $routes->delete('detailpaket/delete/(:num)', 'admin\DetailPaketController::delete/$1');

    $routes->get('jam', 'admin\JamController::index');
    $routes->post('jam/store', 'admin\JamController::store');
    $routes->post('jam/update/(:num)', 'admin\JamController::update/$1');
    $routes->delete('jam/delete/(:num)', 'admin\JamController::delete/$1');

    $routes->get('/ulasan', 'admin\UlasanController::index');
    $routes->post('/ulasan/delete/(:num)', 'admin\UlasanController::delete/$1');

    $routes->get('/data_pemesanan', 'admin\PemesananController::pemesanan');
    $routes->post('data_pemesanan/updateStatus/(:num)', 'admin\PemesananController::updateStatus/$1');
    $routes->post('data_pemesanan/delete/(:num)', 'admin\PemesananController::delete/$1');

    $routes->get('/data_transaksi', 'admin\TransaksiController::transaksi');

});