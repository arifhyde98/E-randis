<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('cek-kendaraan', 'Home::cekKendaraan');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

$routes->group('admin', ['filter' => 'adminauth'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('kendaraan', 'KendaraanDinas::index');
    $routes->get('kendaraan/create', 'KendaraanDinas::create');
    $routes->post('kendaraan', 'KendaraanDinas::store');
    $routes->get('kendaraan/(:num)/edit', 'KendaraanDinas::edit/$1');
    $routes->post('kendaraan/(:num)', 'KendaraanDinas::update/$1');
    $routes->post('kendaraan/(:num)/delete', 'KendaraanDinas::delete/$1');
});
