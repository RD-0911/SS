<?php

namespace Config;

use Config\Services;

$routes = Services::routes();

// -------------------------------------------------------
// Rutas del sistema (no tocar)
// -------------------------------------------------------
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

// -------------------------------------------------------
// Configuración del router
// -------------------------------------------------------
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Auth');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// -------------------------------------------------------
// RUTAS PÚBLICAS: Login / Registro
// -------------------------------------------------------
$routes->get('/', 'Auth::index');
$routes->get('auth', 'Auth::index');
$routes->post('auth/login', 'Auth::login');

// Logout (acepta GET/POST)
$routes->match(['get','post'], 'logout', 'Auth::logout');

// Registro de usuarios (si lo requieres público)
$routes->get('registro', 'Auth::registro');
$routes->post('registro', 'Auth::guardar');

// -------------------------------------------------------
// RUTAS PRIVADAS: requieren sesión (filtro auth)
// -------------------------------------------------------
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    // ----------------- PANEL ADMIN (tipo 1) -----------------
    $routes->group('panel', ['filter' => 'nocache'], static function ($routes) {
        $routes->get('/', 'PanelController::index');        // panel.php
        $routes->get('usuarios', 'PanelController::usuarios');
        $routes->get('catalogo', 'Catalogo::index');
        $routes->get('registro', 'PanelController::registro');

        // Perfil (admin)
        $routes->post('update-profile', 'PanelController::updateProfile');   // POST foto/estado
        $routes->get('get-profile-data', 'PanelController::getProfileData'); // GET datos perfil
    });

    // ----------------- PANEL USUARIO (tipo 2) -----------------
    $routes->group('panel2', ['filter' => 'nocache'], static function ($routes) {
        $routes->get('/', 'PanelController::usuario');   // panel2.php
        $routes->post('update-profile', 'PanelController::updateProfile');
        $routes->get('get-profile-data', 'PanelController::getProfileData');
    });

    // ----------------- HOME (gestión de usuarios) -----------------
    $routes->group('home', ['filter' => 'nocache'], static function ($routes) {
        $routes->get('/', 'Home::index');
        $routes->get('editar/(:num)', 'Home::editar/$1');
        $routes->post('actualizar/(:num)', 'Home::actualizar/$1');
        $routes->post('eliminar/(:num)', 'Home::eliminar/$1');

        // 🔹 Rutas para manejar el tipo (rol) de usuario
        $routes->get('permisosDe/(:num)', 'Home::permisosDe/$1');         // obtener tipo
        $routes->post('guardarPermisos/(:num)', 'Home::guardarPermisos/$1'); // guardar tipo
    });

    // ----------------- CATÁLOGO -----------------
    $routes->group('catalogo', ['filter' => 'nocache'], static function ($routes) {
        $routes->get('/', 'Catalogo::index');
        $routes->get('colonias/(:num)', 'Catalogo::getColonias/$1');
        $routes->get('calles/(:num)', 'Catalogo::getCalles/$1');

        $routes->post('agregar/(:segment)', 'Catalogo::agregar/$1');
        $routes->post('editar/(:segment)/(:num)', 'Catalogo::editar/$1/$2');
        $routes->post('eliminar/(:segment)/(:num)', 'Catalogo::eliminar/$1/$2');
    });

    // ----------------- CONSCRIPTOS -----------------
    $routes->group('conscriptos', ['filter' => 'nocache'], static function ($routes) {
        $routes->get('/', 'Conscriptos::index');
        $routes->get('get/(:num)', 'Conscriptos::get/$1');

        // Altas
        $routes->get('registro', 'Conscriptos::registro');
        $routes->post('guardar', 'Conscriptos::guardar');

        // Edición / actualización
        $routes->get('editar/(:num)', 'Conscriptos::editar/$1');
        $routes->post('actualizar', 'Conscriptos::actualizar');

        // Eliminación
        $routes->post('eliminar/(:num)', 'Conscriptos::eliminar/$1');

        // Exportar CSV
        $routes->get('exportar', 'Conscriptos::exportar');
    });
});

// -------------------------------------------------------
// Rutas por entorno (development/production/testing)
// -------------------------------------------------------
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
