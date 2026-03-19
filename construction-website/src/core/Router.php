<?php

namespace App\Core;

class Router {
    protected array $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function dispatch() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        if (isset($this->routes[$method][$uri])) {
            $callback = $this->routes[$method][$uri];

            if (is_array($callback)) {
                $controller = new $callback[0]();
                $action = $callback[1];
                $controller->$action();
            } else {
                call_user_func($callback);
            }
        } else {
            // Handle 404
            http_response_code(404);
            echo "404 Not Found";
        }
    }
}
