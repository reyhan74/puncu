<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------------------------------------------------------------------
// Publik
// ---------------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('/profil', 'Home::profil');
$routes->get('/wisata', 'Home::wisata');
$routes->get('/kopi', 'Home::kopi');
$routes->get('/umkm', 'Home::umkm');
$routes->get('/berita', 'Berita::index');
$routes->get('/berita/(:segment)', 'Berita::show/$1');
$routes->get('/kontak', 'Kontak::index');
$routes->post('/kontak', 'Kontak::submit');

// ---------------------------------------------------------------------
// Admin CMS
// ---------------------------------------------------------------------
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes): void {
    $routes->get('login', 'Auth::loginForm');
    $routes->post('login', 'Auth::login');
    $routes->post('logout', 'Auth::logout');

    $routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
        $routes->get('/', 'Dashboard::index');

        $routes->get('pengaturan', 'Settings::index');
        $routes->post('pengaturan', 'Settings::save');

        $routes->get('pesan', 'Messages::index');
        $routes->get('pesan/(:num)', 'Messages::show/$1');
        $routes->post('pesan/(:num)/baca', 'Messages::markUnread/$1');
        $routes->post('pesan/(:num)/hapus', 'Messages::delete/$1');

        $routes->get('akun', 'Account::index');
        $routes->post('akun', 'Account::save');

        $resources = [
            'posts', 'categories', 'gallery',
            'perangkat', 'lembaga',
            'wisata_pos', 'checklist', 'kopi', 'umkm', 'fasilitas',
            'faq',
        ];

        foreach ($resources as $resource) {
            $routes->get($resource, 'Crud::index/' . $resource);
            $routes->get($resource . '/baru', 'Crud::create/' . $resource);
            $routes->post($resource, 'Crud::store/' . $resource);
            $routes->get($resource . '/(:num)/edit', 'Crud::edit/' . $resource . '/$1');
            $routes->post($resource . '/(:num)', 'Crud::update/' . $resource . '/$1');
            $routes->post($resource . '/(:num)/hapus', 'Crud::delete/' . $resource . '/$1');
        }
    });
});
