<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, string $controller, string $method, bool $auth = false): void
    {
        $this->addRoute('GET', $path, $controller, $method, $auth);
    }

    public function post(string $path, string $controller, string $method, bool $auth = false): void
    {
        $this->addRoute('POST', $path, $controller, $method, $auth);
    }

    public function put(string $path, string $controller, string $method, bool $auth = false): void
    {
        $this->addRoute('PUT', $path, $controller, $method, $auth);
    }

    public function delete(string $path, string $controller, string $method, bool $auth = false): void
    {
        $this->addRoute('DELETE', $path, $controller, $method, $auth);
    }

    private function addRoute(string $httpMethod, string $path, string $controller, string $method, bool $auth): void
    {
        $this->routes[] = [
            'httpMethod' => $httpMethod,
            'path' => $path,
            'controller' => $controller,
            'method' => $method,
            'auth' => $auth,
        ];
    }

    public function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $requestUri = rtrim($requestUri, '/');

        foreach ($this->routes as $route) {
            $params = $this->matchRoute($route['path'], $requestUri);

            if ($route['httpMethod'] === $requestMethod && $params !== null) {
                if ($route['auth']) {
                    $user = $this->authenticate();
                    if ($user === null) {
                        Response::json(['error' => 'Unauthorized'], 401);

                        return;
                    }
                    $params['__user'] = $user;
                }

                $controllerClass = 'App\\Controllers\\'.$route['controller'];
                $controllerInstance = new $controllerClass();
                $controllerInstance->{$route['method']}($params);

                return;
            }
        }

        Response::json(['error' => 'Route not found'], 404);
    }

    private function matchRoute(string $routePath, string $requestUri): ?array
    {
        $routePath = rtrim($routePath, '/');
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $routePath);
        $pattern = '@^'.$pattern.'$@';

        if (preg_match($pattern, $requestUri, $matches)) {
            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[$key] = $value;
                }
            }

            return $params;
        }

        return null;
    }

    private function authenticate(): ?array
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (!str_starts_with($authHeader, 'Bearer ')) {
            return null;
        }

        $token = substr($authHeader, 7);

        $db = Database::getInstance();
        $stmt = $db->prepare('SELECT id, login FROM users WHERE token = ? AND token IS NOT NULL');
        $stmt->execute([$token]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $user ?: null;
    }
}
