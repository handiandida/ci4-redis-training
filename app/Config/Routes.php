<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('testredis', 'TestRedis::index');

$routes->get('login', 'Auth::loginForm');
$routes->post('login', 'Auth::login');
$routes->get('register', 'Auth::registerForm');
$routes->post('register', 'Auth::register');
$routes->get('logout', 'Auth::logout');

$routes->get('dashboard', 'Dashboard::index');

$routes->get('employee', 'Employee::index');
$routes->get('employee/(:num)', 'Employee::show/$1');
$routes->post('employee', 'Employee::create');
$routes->put('employee/(:num)', 'Employee::update/$1');
$routes->delete('employee/(:num)', 'Employee::delete/$1');
$routes->get('employee/clear-cache', 'Employee::clearCache');

$routes->group('users', ['filter' => 'jwt'], function ($routes) {
    $routes->get('/', 'Users::index');
    $routes->get('create', 'Users::create');
    $routes->post('store', 'Users::store');
    $routes->get('edit/(:num)', 'Users::edit/$1');
    $routes->post('update/(:num)', 'Users::update/$1');
    $routes->get('delete/(:num)', 'Users::delete/$1');
});




