<?php

declare(strict_types=1);

use App\Core\Router;

/** @var Router $router */

$router->post('/api/auth/login', 'AuthController', 'login');
$router->post('/api/auth/register', 'AuthController', 'register');

$router->get('/api/users', 'UserController', 'index', true);
$router->post('/api/users/access', 'UserController', 'grantAccess', true);

$router->get('/api/books', 'BookController', 'index', true);
$router->post('/api/books', 'BookController', 'store', true);
$router->get('/api/books/{id}', 'BookController', 'show', true);
$router->put('/api/books/{id}', 'BookController', 'update', true);
$router->delete('/api/books/{id}', 'BookController', 'destroy', true);
$router->post('/api/books/{id}/restore', 'BookController', 'restore', true);

$router->get('/api/users/{userId}/books', 'BookController', 'userBooks', true);

$router->get('/api/search', 'SearchController', 'search', true);

$router->post('/api/books/found', 'BookController', 'saveFound', true);
