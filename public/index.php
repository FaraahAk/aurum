<?php
require '../app/init.php';

$controllerName = $_GET['controller'] ?? 'shop';
$action = $_GET['action'] ?? 'index';

$controllers = [
    'shop'  => 'ShopController',
    'auth'  => 'AuthController',
    'admin' => 'AdminController',
    'api'   => 'ApiController',
];

if (!isset($controllers[$controllerName])) {
    http_response_code(404);
    exit('Page introuvable');
}

$class = $controllers[$controllerName];
$controller = new $class();

if (!is_callable([$controller, $action])) {
    http_response_code(404);
    exit('Action introuvable');
}

$controller->$action();
