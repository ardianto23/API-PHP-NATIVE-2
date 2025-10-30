<?php
require __DIR__ . '/../config/Database.php';
require __DIR__ . '/../src/Router.php';
require __DIR__ . '/../src/Controllers/UserController.php';

use Src\Router;
use Src\Controllers\UserController;

$pdo = Database::getInstance();
$userController = new UserController($pdo);

// Tambahkan base path sesuai folder project
$router = new Router('/api-php-native/public');

// Semua admin
$router->add('GET', '/api/v1/users', [$userController, 'index']);

// Admin berdasarkan ID
$router->add('GET', '/api/v1/users/{id}', [$userController, 'show']);

$router->run();
