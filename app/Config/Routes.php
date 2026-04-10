<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route → login page
$routes->get('/', 'AuthController::login');

// Auth routes
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/unauthorized', 'AuthController::unauthorized');

// Student routes
$routes->group('student', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'StudentController::index');
});

// Teacher routes
$routes->group('teacher', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'DashboardController::teacher');
});

// Admin routes
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'DashboardController::admin');
    $routes->get('roles', 'Admin\RoleController::index');
    $routes->get('users', 'Admin\UserAdminController::index');
});
