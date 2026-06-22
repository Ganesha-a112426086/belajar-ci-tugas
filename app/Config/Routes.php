<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/menu', 'Home::menu');

// Rute untuk melihat tabel daftar pesanan (Read)
$routes->get('/pesanan', 'Home::pesanan');

// Rute untuk memproses form masuk ke database (Create)
$routes->post('/pesanan/simpan', 'Home::simpan_pesanan');
$routes->get('/tambah-menu', 'Home::tambah_menu');
$routes->post('/tambah-menu/simpan', 'Home::simpan_menu');
$routes->get('/hapus-menu/(:num)', 'Home::hapus_menu/$1');