<?php

use CodeIgniter\Router\RouteCollection;

$routes->setAutoRoute(false);

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/login', 'AuthController::login');
$routes->get('/register', 'AuthController::register');

$routes->post('/salvarCadastro', 'AuthController::salvarCadastro');
$routes->post('/autenticar', 'AuthController::autenticar');

$routes->get('/logout', 'AuthController::logout');

$routes->get('/feed', 'FeedController::index', ['filter' => 'auth']);

$routes->get('/perfil', 'FeedController::index', ['filter' => 'auth']);

$routes->get('/dashboard', 'FeedController::index', ['filter' => 'auth']);

$routes->get('/post/create', 'FeedController::index', ['filter' => 'auth']);

$routes->get('/post/edit', 'FeedController::index', ['filter' => 'auth']);

