<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/auth', 'Auth::index');
$routes->post('/auth/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/register', 'Auth::register');
$routes->post('/register/save', 'Auth::saveRegister');
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);

$routes->get('/barang', 'Barang::index');
$routes->get('/barang/create', 'Barang::create');
$routes->post('/barang/store', 'Barang::store');
$routes->get('/barang/edit/(:num)', 'Barang::edit/$1');
$routes->post('/barang/update/(:num)', 'Barang::update/$1');
$routes->get('/barang/delete/(:num)', 'Barang::delete/$1');

$routes->get('/kategori', 'Kategori::index');
$routes->get('/kategori/create', 'Kategori::create');
$routes->post('/kategori/store', 'Kategori::store');
$routes->get('/kategori/edit/(:num)', 'Kategori::edit/$1');
$routes->post('/kategori/update/(:num)', 'Kategori::update/$1');
$routes->get('/kategori/delete/(:num)', 'Kategori::delete/$1');

$routes->get('/stok/masuk', 'StokController::stokMasuk');
$routes->post('/stok/masuk/proses', 'StokController::prosesStokMasuk');

$routes->get('/stok/keluar', 'StokController::stokKeluar');
$routes->post('/stok/keluar/proses', 'StokController::prosesStokKeluar');

$routes->get('/stokmasuk', 'StokMasuk::index');
$routes->post('/stokmasuk/save', 'StokMasuk::save');

$routes->get('supplier', 'SupplierController::index');
$routes->post('supplier/store', 'SupplierController::store');
$routes->get('supplier/delete/(:num)', 'SupplierController::delete/$1');

$routes->get('laporan', 'LaporanController::index');

