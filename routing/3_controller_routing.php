<?php
class Router {
    private $routes = [];
    
    public function addRoute($path, $controller) {
        $this->routes[$path] = $controller;
    }
    
    public function dispatch() {
        $path = $_GET['route'] ?? '/';
        if (isset($this->routes[$path])) {
            $controller = new $this->routes[$path]();
            $controller->handle();
        } else {
            echo "404";
        }
    }
}

class HomeController {
    public function handle() {
        echo "<h2>Home</h2><a href='?route=/about'>About</a>";
    }
}

class AboutController {
    public function handle() {
        echo "<h2>About</h2><a href='?route=/'>Home</a>";
    }
}

$router = new Router();
$router->addRoute('/', 'HomeController');
$router->addRoute('/about', 'AboutController');
$router->dispatch();
?>