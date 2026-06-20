<?php

namespace App\Core;

class Router
{
    private array $routes = [];
    private string $currentController = 'Dashboard';
    private string $currentAction = 'index';
    private array $currentParams = [];

    public function add(string $route, string $controller, string $action): void
    {
        $this->routes[$route] = [
            'controller' => $controller,
            'action' => $action
        ];
    }

    public function dispatch(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = str_replace('/emploi/public/', '', $uri);
        $uri = trim($uri, '/');

        if (empty($uri) || $uri === 'public') {
            $uri = 'dashboard/index';
        }

        $parts = explode('/', $uri);
        $this->currentController = ucfirst($parts[0] ?? 'Dashboard');
        $this->currentAction = $parts[1] ?? 'index';
        $this->currentParams = array_slice($parts, 2);

        $this->loadController();
    }

    private function loadController(): void
    {
        $controllerClass = "App\\Controllers\\{$this->currentController}Controller";
        
        if (!class_exists($controllerClass)) {
            header("HTTP/1.0 404 Not Found");
            die("Contrôleur {$this->currentController} non trouvé");
        }

        $controller = new $controllerClass();
        $action = $this->currentAction . 'Action';

        if (!method_exists($controller, $action)) {
            header("HTTP/1.0 404 Not Found");
            die("Action {$this->currentAction} non trouvée");
        }

        call_user_func_array([$controller, $action], $this->currentParams);
    }

    public static function url(string $controller = '', string $action = '', array $params = []): string
    {
        $url = '/emploi/public/' . strtolower($controller) . '/' . $action;
        if (!empty($params)) {
            $url .= '/' . implode('/', $params);
        }
        return $url;
    }
}
