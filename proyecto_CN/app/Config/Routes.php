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
$routes->get('admin/cursos', 'AdminPage::cursos');

// API
$routes->group('api', function($routes) {

    // AUTH
    $routes->post('login', 'Auth::login');
    $routes->post('register', 'Auth::register');

    // PROTEGIDAS
    $routes->group('', ['filter' => 'authToken'], function($routes) {

        // -------- PERFIL --------
        $routes->get('perfil', 'Usuario::perfil');
        $routes->post('perfil/actualizar', 'Usuario::actualizar');
        $routes->post('perfil/avatar', 'Usuario::subirAvatar');


        // -------- CURSOS (ALUMNO) --------
        $routes->get('cursos', 'Curso::index');
        $routes->get('cursos/(:num)', 'Curso::ver/$1');

        $routes->get('cursos/mis-cursos', 'Curso::misCursos');
        $routes->get('certificados', 'Curso::misCertificados');

        $routes->post('cursos/(:num)/calificar', 'Curso::calificar/$1');
        $routes->get('cursos/(:num)/certificado', 'Curso::generarCertificado/$1');


        // -------- LECCIONES --------
        $routes->get('cursos/(:num)/lecciones', 'Leccion::porCurso/$1');
        $routes->post('lecciones/(:num)/completar', 'Leccion::completar/$1');

        // ADMIN
        $routes->group('admin', function($routes) {

            // CURSOS
            $routes->get('cursos', 'AdminCurso::index');
            $routes->post('cursos', 'AdminCurso::crear');
            $routes->delete('cursos/(:num)', 'AdminCurso::eliminar/$1');

            // LECCIONES
            $routes->get('cursos/(:num)/lecciones', 'AdminLeccion::porCurso/$1');
            $routes->post('lecciones/upload', 'AdminLeccion::upload');
            $routes->delete('lecciones/(:num)', 'AdminLeccion::eliminar/$1');

            // PROFESORES
            $routes->get('profesores', 'AdminProfesor::index');
            $routes->post('profesores', 'AdminProfesor::crear');
            $routes->delete('profesores/(:num)', 'AdminProfesor::eliminar/$1');
        });
    });
});