<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ================== WEB (jika perlu) ==================
$routes->get('/', 'Home::index');

$routes->get('test/oracle', 'TestDb::oracle');
$routes->get('test/sqlserver', 'TestDb::sqlserver');

// ================== OPTIONS (CORS FIX) ==================
$routes->options('api/(:any)', function () {
    return response()->setStatusCode(200);
});

// ================== API ==================
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function ($routes) {
    $routes->post('login', 'Login::index');
    $routes->post('radiologi', 'Radiologi::index');
    $routes->post('jadwaldokter', 'JadwalDokter::index');
});



