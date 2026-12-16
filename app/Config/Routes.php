<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// Semua role yang sudah login bisa mengakses dashboard
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'role']);

// Contoh pembatasan akses per peran (akan diisi controller-nya di tahap berikutnya)

$routes->get('laporan', 'Laporan::index', ['filter' => 'role:owner,admin']);

$routes->group('kategori', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('/', 'Kategori::index');
    $routes->post('store', 'Kategori::store');
    $routes->post('update/(:num)', 'Kategori::update/$1');
    $routes->post('delete/(:num)', 'Kategori::delete/$1');
});

$routes->group('produk', ['filter' => 'role:admin,staf_gudang'], static function ($routes) {
    $routes->get('/', 'Produk::index');
    $routes->post('store', 'Produk::store');
    $routes->post('update/(:num)', 'Produk::update/$1');
    $routes->post('delete/(:num)', 'Produk::delete/$1');
});

$routes->group('pelanggan', ['filter' => 'role:admin,kasir'], static function ($routes) {
    $routes->get('/', 'Pelanggan::index');
    $routes->post('store', 'Pelanggan::store');
    $routes->post('update/(:num)', 'Pelanggan::update/$1');
    $routes->post('delete/(:num)', 'Pelanggan::delete/$1');
});

$routes->group('pemasok', ['filter' => 'role:admin,staf_gudang'], static function ($routes) {
    $routes->get('/', 'Pemasok::index');
    $routes->post('store', 'Pemasok::store');
    $routes->post('update/(:num)', 'Pemasok::update/$1');
    $routes->post('delete/(:num)', 'Pemasok::delete/$1');
});

$routes->group('pengguna', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('/', 'Pengguna::index');
    $routes->post('store', 'Pengguna::store');
    $routes->post('update/(:num)', 'Pengguna::update/$1');
    $routes->post('delete/(:num)', 'Pengguna::delete/$1');
});

$routes->group('penjualan', ['filter' => 'role:kasir,admin'], static function ($routes) {
    $routes->get('/', 'Penjualan::index');
    $routes->get('baru', 'Penjualan::baru', ['filter' => 'role:kasir']);
    $routes->post('store', 'Penjualan::store', ['filter' => 'role:kasir']);
    $routes->get('struk/(:num)', 'Penjualan::struk/$1');
    $routes->post('batal/(:num)', 'Penjualan::batal/$1', ['filter' => 'role:admin']);
});

$routes->group('pembelian', ['filter' => 'role:staf_gudang,admin'], static function ($routes) {
    $routes->get('/', 'Pembelian::index');
    $routes->get('baru', 'Pembelian::baru');
    $routes->post('store', 'Pembelian::store');
    $routes->get('detail/(:num)', 'Pembelian::detail/$1');
});

$routes->group('stok', ['filter' => 'role:staf_gudang,admin'], static function ($routes) {
    $routes->get('opname', 'Stok::opname');
    $routes->post('opname', 'Stok::simpanOpname');
    $routes->get('riwayat', 'Stok::riwayat');
});

