<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// TES SEMENTARA: di luar grup auth
$routes->get('produk', 'Produk::index');

// Hanya tamu (belum login)
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'Auth::index');
    $routes->post('login', 'Auth::attempt');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::store');
});

// Harus login (role apa pun)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('logout', 'Auth::logout');
    $routes->get('dashboard', 'Dashboard::index');
});

// Harus login DAN role admin
$routes->group('', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->post('produk/hapus/(:num)', 'Produk::hapus/$1');
    $routes->get('admin/pengguna', 'Admin\Pengguna::index');
    $routes->post('admin/pengguna/(:num)/role', 'Admin\Pengguna::ubahRole/$1');
});