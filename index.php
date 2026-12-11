<?php
// index.php → front controller: TOTES les peticions passen per aquí
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Tasca.php';
require_once __DIR__ . '/helpers/FlashMessages.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/TaskController.php';
require_once __DIR__ . '/Router.php';

session_start();

$router = new Router();

// Les vistes fan servir BASE_PATH per construir les URLs
define('BASE_PATH', $router->getBasePath());

// Rutes
$router->addRoute('GET',  '/',                    'HomeController', 'index');
$router->addRoute('GET',  '/tasques',             'TaskController', 'index');
$router->addRoute('GET',  '/tasques/create',      'TaskController', 'create');
$router->addRoute('POST', '/tasques',             'TaskController', 'store');
$router->addRoute('GET',  '/tasques/{id}/edit',   'TaskController', 'edit');
$router->addRoute('POST', '/tasques/{id}',        'TaskController', 'update');
$router->addRoute('POST', '/tasques/{id}/delete', 'TaskController', 'destroy');

// Processar la petició actual
$router->dispatch();
