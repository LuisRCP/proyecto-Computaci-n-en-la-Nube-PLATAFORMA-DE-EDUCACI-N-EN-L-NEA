<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('api', function($routes) {
    $routes->post('login', 'Auth::login');
    $routes->post('register', 'Auth::register');

    // Rutas protegidas
    $routes->get('perfil', 'Usuario::perfil', ['filter' => 'authToken']);
});