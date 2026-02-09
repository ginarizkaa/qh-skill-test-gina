<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->group('api', function($routes) {
    $routes->post('products/list', 'ProductController::getList');
    $routes->resource('products', ['controller' => 'ProductController']);
});
