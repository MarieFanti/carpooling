<?php
namespace App\Core;

class Router {
    public function dispatch($uri) {
        $uri = trim($uri, '/');

        if ($uri === '') {
            $controller = 'HomeController';
            $method = 'index';
        } else {
            $segments = explode('/', $uri);
            $controller = ucfirst($segments[0]) . 'Controller';
            $method = $segments[1] ?? 'index';
        }

        $controllerClass = "\\App\\Controllers\\$controller";

        if (class_exists($controllerClass)) {
            $obj = new $controllerClass();
            if (method_exists($obj, $method)) {
                $obj->$method();
            } else {
                http_response_code(404);
                echo "Méthode $method non trouvée";
            }
        } else {
            http_response_code(404);
            echo "Contrôleur $controller non trouvé";
        }
    }
}