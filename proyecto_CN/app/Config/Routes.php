<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
    $routes->get('login', 'AuthPage::login');
    $routes->get('register', 'AuthPage::register');
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('curso/(:num)', 'CursoPage::ver/$1');
    $routes->get('perfil', 'UsuarioPage::index');
    $routes->get('mis-cursos', 'CursoPage::misCursos');
    $routes->get('mis-certificados', 'CursoPage::misCertificados');
    

$routes->group('api', function($routes) {

    $routes->post('login', 'Auth::login');
    $routes->post('register', 'Auth::register');

    // PROTEGIDAS
    $routes->get('perfil', 'Usuario::perfil', ['filter' => 'authToken']);
    $routes->get('perfil', 'Usuario::perfil', ['filter' => 'authToken']);
    $routes->post('perfil/actualizar', 'Usuario::actualizar', ['filter' => 'authToken']);
    $routes->post('perfil/avatar', 'Usuario::subirAvatar', ['filter' => 'authToken']);
    $routes->get('cursos/mis-cursos', 'Curso::misCursos', ['filter' => 'authToken']);

    // CURSOS
    $routes->get('cursos', 'Curso::index', ['filter' => 'authToken']);
    $routes->get('cursos/(:num)', 'Curso::ver/$1', ['filter' => 'authToken']);
    $routes->post('cursos/(:num)/calificar', 'Curso::calificar/$1', ['filter' => 'authToken']);
    $routes->get('cursos/(:num)/certificado', 'Curso::generarCertificado/$1', ['filter' => 'authToken']);
    $routes->get('certificados', 'Curso::misCertificados', ['filter' => 'authToken']);

    // LECCIONES
    $routes->get('cursos/(:num)/lecciones', 'Leccion::porCurso/$1', ['filter' => 'authToken']);
    $routes->post('lecciones/(:num)/completar', 'Leccion::completar/$1', ['filter' => 'authToken']);
});