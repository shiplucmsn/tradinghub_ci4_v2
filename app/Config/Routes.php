<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Index::index');
$routes->setAutoRoute(true);

$routes->get('admin/login', 'Administration::index');
$routes->get('administration', 'Administration::index');
$routes->get('administration/dashboard', 'Administration::dashboard');
$routes->post('administration/userLogin', 'Administration::userLogin');

$routes->set404Override('App\Controllers\MyCustom404Ctrl::index');
