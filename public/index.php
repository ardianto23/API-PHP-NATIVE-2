<?php
use Src\Router;
use Src\Controllers\UserController;

require __DIR__ . '/../src/Router.php';
require __DIR__ . '/../src/Controllers/UserController.php';

$router = new Router();
$userController = new UserController();

// Route daftar semua user
$router->add('GET', '/api/v1/users', [$userController, 'index']);

// Route tampilkan user ID 1 (contoh)
$router->add('GET', '/api/v1/users/1', fn() => $userController->show(1));

$router->run();
