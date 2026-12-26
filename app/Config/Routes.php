<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ----- Halaman publik (tanpa login) -----
$routes->get('/', 'Home::index');
    $routes->get('katalog', 'Katalog::index');
    $routes->get('buku/(:num)', 'Katalog::detail/$1');
    $routes->get('tentang-kami', 'Halaman::tentang');
    $routes->get('kontak', 'Halaman::kontak');
    $routes->get('galeri', 'Halaman::galeri');

// ----- Hanya tamu (belum login) -----
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'Auth::index');
    $routes->post('login', 'Auth::attempt');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::store');
});

// ----- Harus login -----
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('logout', 'Auth::logout');
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('profil', 'Profil::index');
    $routes->get('profil/edit', 'Profil::edit');
    $routes->post('profil/update', 'Profil::update');
    $routes->post('profil/password', 'Profil::password');

    $routes->get('buku-saya', 'BukuSaya::index');
    $routes->get('buku-saya/tambah', 'BukuSaya::tambah');
    $routes->post('buku-saya/simpan', 'BukuSaya::simpan');
    $routes->get('buku-saya/(:num)/edit', 'BukuSaya::edit/$1');
    $routes->post('buku-saya/(:num)/update', 'BukuSaya::update/$1');
    $routes->post('buku-saya/(:num)/hapus', 'BukuSaya::hapus/$1');
});

// ----- Hanya admin -----
$routes->group('', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('admin/pengguna', 'Admin\Pengguna::index');
    $routes->get('admin/pengguna/tambah', 'Admin\Pengguna::tambah');
    $routes->post('admin/pengguna/simpan', 'Admin\Pengguna::simpan');
    $routes->get('admin/pengguna/(:num)/edit', 'Admin\Pengguna::edit/$1');
    $routes->post('admin/pengguna/(:num)/update', 'Admin\Pengguna::update/$1');
    $routes->post('admin/pengguna/(:num)/role', 'Admin\Pengguna::ubahRole/$1');
    $routes->post('admin/pengguna/(:num)/hapus', 'Admin\Pengguna::hapus/$1');
    $routes->get('admin/pengguna/(:num)/password', 'Admin\Pengguna::password/$1');
    $routes->post('admin/pengguna/(:num)/password', 'Admin\Pengguna::simpanPassword/$1');

    $routes->get('admin/produk', 'Admin\Produk::index');
    $routes->get('admin/produk/(:num)/edit', 'Admin\Produk::edit/$1');
    $routes->post('admin/produk/(:num)/update', 'Admin\Produk::update/$1');
    $routes->post('admin/produk/(:num)/hapus', 'Admin\Produk::hapus/$1');
    $routes->get('admin/produk/tambah', 'Admin\Produk::tambah');
    $routes->post('admin/produk/simpan', 'Admin\Produk::simpan');
});

