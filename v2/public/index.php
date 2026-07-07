<?php

require '../vendor/autoload.php';

use App\Utils\ApiResponse;
use Core\Router;


header("Content-Type: application/json; charset=UTF-8");

$router = new Router();

$router->add('/public/activities/get', array(
    'controller' => 'ActivityController',
    'action' => 'getAllActivities'
));
$router->add('/public/activities/get/{id}', array(
    'controller' => 'ActivityController',
    'action' => 'getActivityById'
));
$router->add('/public/activities/create', array(
    'controller' => 'ActivityController',
    'action' => 'createActivity'
));
$router->add('/public/activities/update/{id}', array(
    'controller' => 'ActivityController',
    'action' => 'updateActivity'
));
$router->add('/public/activities/delete/{id}', array(
    'controller' => 'ActivityController',
    'action' => 'deleteActivity'
));

$url = $_SERVER['QUERY_STRING'] ?? '';

$urlArray = array(
    'HTTP' => $_SERVER['REQUEST_METHOD'],
    'path' => $url
);

if (!$router->matchRoutes($urlArray)) {
    http_response_code(404);
    $respuesta = new ApiResponse(
        "error",
        404,
        "Ruta no encontrada: $url",
        null
    );
    echo json_encode($respuesta);
    die();
}

$routeParams = $router->getParams();

$controllerName = $routeParams['controller'];
$action = $routeParams['action'];
$id = $routeParams['id'] ?? null;

$method = $_SERVER['REQUEST_METHOD'];
$params = [];

if ($method === 'GET') {
    if ($id !== null) {
        $params[] = intval($id);
    }
} elseif ($method === 'POST') {
    $json = file_get_contents('php://input');
    $params[] = json_decode($json, true);
} elseif ($method === 'PUT') {
    if ($id) {
        $params[] = intval($id);
    }
    $json = file_get_contents('php://input');
    $params[] = json_decode($json, true);
} elseif ($method === 'DELETE') {
    if ($id) {
        $params[] = intval($id);
    }
}

$controllerClass = "App\\Controllers\\" . $controllerName;

if (class_exists($controllerClass)) {
    $controller = new $controllerClass();

    if (method_exists($controller, $action)) {
        call_user_func_array([$controller, $action], $params);
    } else {
        $respuesta = new ApiResponse("error", 500, "El metodo $action no existe en $controllerName", null);
        echo json_encode($respuesta);
    }
} else {
    $respuesta = new ApiResponse("error", 500, "Controlador {$controllerClass} no encontrado", null);
    echo json_encode($respuesta);
}