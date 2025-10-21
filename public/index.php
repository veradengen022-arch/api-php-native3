<?php
use Src\Router;
use Src\Controllers\UserController;

// PERBAIKAN: Ganti _DIR_ menjadi __DIR__ (konstanta magis PHP yang benar)

require __DIR__ . '/../Src/Router.php';
require __DIR__ . '/../Src/Controllers/UserController.php';

$router = new Router();
$userController = new UserController();

$router->add('GET', '/api/v1/users', [$userController, 'index']);
$router->add('GET', '/api/v1/users/1', fn() => $userController->show(1));


$router->run();