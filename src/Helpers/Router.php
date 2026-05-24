<?php

namespace App\Helpers;

class Router
{
    private array $routes = [];

    public function get(string $pattern, string $controller, string $action): void
    {
        $this->addRoute('GET', $pattern, $controller, $action);
    }

    public function post(string $pattern, string $controller, string $action): void
    {
        $this->addRoute('POST', $pattern, $controller, $action);
    }

    public function put(string $pattern, string $controller, string $action): void
    {
        $this->addRoute('PUT', $pattern, $controller, $action);
    }

    public function delete(string $pattern, string $controller, string $action): void
    {
        $this->addRoute('DELETE', $pattern, $controller, $action);
    }

    private function addRoute(string $method, string $pattern, string $controller, string $action): void
    {
        $this->routes["{$method}:{$pattern}"] = [
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $uri    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $uri    = rtrim($uri, '/') ?: '/';

        $uri = preg_replace('#^/api#', '', $uri) ?: '/';

        foreach ($this->routes as $routeKey => $routeData) {
            [$routeMethod, $routePattern] = explode(':', $routeKey, 2);

            if ($routeMethod !== $method) {
                continue;
            }

            $regex = preg_replace('#\{[^/]+\}#', '([^/]+)', $routePattern);
            $regex = "#^{$regex}$#";

            if (preg_match($regex, $uri, $matches)) {
                array_shift($matches);

                $controllerClass = 'App\\Controllers\\' . $routeData['controller'];
                $action          = $routeData['action'];

                if (!class_exists($controllerClass)) {
                    Response::serverError("Controller '{$routeData['controller']}' não encontrado.");
                }

                $controller = new $controllerClass();

                if (!method_exists($controller, $action)) {
                    Response::serverError("Método '{$action}' não encontrado no controller.");
                }

                $controller->$action(...$matches);

                return;
            }
        }

        Response::error("Rota não encontrada: {$method} /api{$uri}", 404);
    }
}
