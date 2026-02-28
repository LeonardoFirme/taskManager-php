<?php
// core/Router.php

declare(strict_types=1);

class Router
{
    protected array $routes = [];

    public function add(string $method, string $uri, string $controllerAction): void
    {
        // Normaliza a rota salvando sempre com uma barra inicial e sem barra final
        $normalizedUri = '/' . trim($uri, '/');

        $this->routes[] = [
            'method' => strtoupper($method),
            'uri'    => $normalizedUri,
            'action' => $controllerAction
        ];
    }

    public function dispatch(string $uri, string $method): void
    {
        $method = strtoupper($method);
        // Normaliza a URI recebida para comparação
        $uri = '/' . trim($uri, '/');

        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === $method) {
                [$controller, $action] = explode('@', $route['action']);

                $controllerPath = __DIR__ . "/../app/Controllers/$controller.php";

                if (file_exists($controllerPath)) {
                    require_once $controllerPath;
                    $controllerInstance = new $controller();
                    $controllerInstance->$action();
                    return;
                }
            }
        }

        // Caso não encontre a rota
        http_response_code(404);
        $view404 = __DIR__ . '/../app/Views/404.php';
        if (file_exists($view404)) {
            require_once $view404;
        } else {
            echo "<h1>404 - Not Found</h1>";
        }
        exit;
    }
}