<?php

$routes->set404Override('App\Controllers\Galat::notFound');
$routes->setAutoRoute(false); // semua URL harus didaftarkan eksplisit

// 1. Route statis
$routes->get('/', 'Home::index');
$routes->get('tentang', 'Home::tentang');

// 2. Redirect: URL lama diarahkan ke URL baru
$routes->addRedirect('beranda', '/');

// 3. Route dengan placeholder + route bernama (as) untuk route_to()
$routes->get('produk', 'Produk::index', ['as' => 'produk.index']);
$routes->get('produk/(:num)', 'Produk::detail/$1', ['as' => 'produk.detail']);
$routes->get('kategori/(:segment)', 'Produk::kategori/$1', ['as' => 'produk.kategori']);

// 4. Dua parameter sekaligus
$routes->get('produk/(:num)/ulasan/(:num)', 'Produk::ulasan/$1/$2');

// 5. Group + filter: semua URL di bawah /admin dijaga filter 'admindemo'
$routes->group('admin', ['filter' => 'admindemo'], static function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index', ['as' => 'admin.dashboard']);
});

$routes->get('akses-ditolak', 'Galat::aksesDitolak');