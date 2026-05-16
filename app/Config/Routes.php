<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Users::index');
$routes->get('users', 'Users::index');
$routes->get('users/profile/(:num)', 'Users::profile/$1');
$routes->get('users/profile', 'Users::profile');
$routes->post('users/save', 'Users::save');
