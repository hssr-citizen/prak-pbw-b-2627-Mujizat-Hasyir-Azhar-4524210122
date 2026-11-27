<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'MahasiswaController::index');
$routes->get('mahasiswa', 'MahasiswaController::index');
$routes->get('mahasiswa/tambah', 'MahasiswaController::create');
$routes->post('mahasiswa/simpan', 'MahasiswaController::store');