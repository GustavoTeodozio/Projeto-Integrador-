<?php
require_once __DIR__ . '/../config/config.php';

$url = $_GET['url'] ?? '';

$routes = [
    '' => ['HomeController', 'index'],
    'tarefas/criar' => ['TaskController', 'create'],
    'tarefas/editar' => ['TaskController', 'edit'],
    'tarefas/deletar' => ['TaskController', 'delete'],
    'alunos' => ['StudentController', 'index'],
    'alunos/criar' => ['StudentController', 'create'],
    'alunos/editar' => ['StudentController', 'edit'],
    'alunos/deletar' => ['StudentController', 'delete']
];

$controllerName = 'HomeController';
$methodName = 'index';
$params = [];

if (!empty($url)) {
    $urlParts = explode('/', trim($url, '/'));
    
    if (count($urlParts) >= 2) {
        $route = $urlParts[0] . '/' . $urlParts[1];
        if (isset($routes[$route])) {
            $controllerName = $routes[$route][0];
            $methodName = $routes[$route][1];
            $params = array_slice($urlParts, 2);
        } else {
            $route = $urlParts[0];
            if (isset($routes[$route])) {
                $controllerName = $routes[$route][0];
                $methodName = $routes[$route][1];
                $params = array_slice($urlParts, 1);
            }
        }
    } else {
        $route = $urlParts[0];
        if (isset($routes[$route])) {
            $controllerName = $routes[$route][0];
            $methodName = $routes[$route][1];
        }
    }
}

$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
    
    if (method_exists($controller, $methodName)) {
        if (!empty($params)) {
            call_user_func_array([$controller, $methodName], $params);
        } else {
            $controller->$methodName();
        }
    } else {
        die("Método não encontrado: $methodName");
    }
} else {
    die("Controller não encontrado: $controllerName");
}
?>

