<?php
// public/index.php

declare(strict_types=1);

require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/UserController.php';
require_once __DIR__ . '/../app/Controllers/TaskController.php';
require_once __DIR__ . '/../app/Controllers/CategoryController.php';

$router = new Router();

// Auth
$router->add('GET', '/login', 'AuthController@showLogin');
$router->add('POST', '/login', 'AuthController@login');
$router->add('GET', '/logout', 'AuthController@logout');

// User
$router->add('GET', '/profile', 'UserController@profile');
$router->add('POST', '/profile/update', 'UserController@update');

// Tasks & Dashboard
$router->add('GET', '/dashboard', 'TaskController@index');
$router->add('GET', '/tasks/archived', 'TaskController@archived');
$router->add('GET', '/task/archive', 'TaskController@archive');
$router->add('POST', '/task/store', 'TaskController@store');
$router->add('GET', '/task/delete', 'TaskController@destroy');
$router->add('POST', '/task/update-status', 'TaskController@updateStatus');
$router->add('GET', '/task/export', 'TaskController@export');

// Categories
$router->add('GET', '/categories', 'CategoryController@index');
$router->add('POST', '/category/store', 'CategoryController@store');
$router->add('GET', '/category/delete', 'CategoryController@destroy');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = '/taskManager-php/public';
if (str_starts_with($uri, $basePath)) $uri = substr($uri, strlen($basePath));
if ($uri === '' || $uri === '/') { header('Location: /login'); exit; }

$router->dispatch($uri, $_SERVER['REQUEST_METHOD']);