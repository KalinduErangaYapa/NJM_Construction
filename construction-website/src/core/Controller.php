<?php

namespace App\Core;

class Controller {
    protected function view(string $path, array $data = []) {
        extract($data);
        $viewPath = __DIR__ . '/../views/' . $path . '.php';
        
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            die("View file not found: $viewPath");
        }
    }

    protected function redirect(string $url) {
        header("Location: $url");
        exit;
    }
    
    protected function json(array $data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
