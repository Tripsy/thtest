<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

class Router
{
    protected array $routes = [];

    public function get(string $uri, callable|array $action): void
    {
        $this->addRoute('GET', $uri, $action);
    }

    public function post(string $uri, callable|array $action): void
    {
        $this->addRoute('POST', $uri, $action);
    }

    public function delete(string $uri, callable|array $action): void
    {
        $this->addRoute('DELETE', $uri, $action);
    }

    public function put(string $uri, callable|array $action): void
    {
        $this->addRoute('PUT', $uri, $action);
    }

    public function patch(string $uri, callable|array $action): void
    {
        $this->addRoute('PATCH', $uri, $action);
    }

    private function addRoute(string $method, string $uri, callable|array $action): void
    {
        $this->routes[$method][$uri] = $action;
    }

    public function dispatch(string $uri, string $method): void
    {
        $method = strtoupper($method);

        if (!isset($this->routes[$method])) {
            http_response_code(404);
            echo "404 Not Found";
            return;
        }

        $uri = rtrim(parse_url($uri, PHP_URL_PATH), '/');
        $uri = $uri === '' ? '/' : $uri;

        foreach ($this->routes[$method] as $route => $action) {
            $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $route);
            $pattern = '#^' . rtrim($pattern, '/') . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                // Extract only named parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                if (is_array($action)) {
                    [$class, $methodName] = $action;
                    $controller = new $class();
                    call_user_func_array([$controller, $methodName], $params);
                } elseif (is_callable($action)) {
                    call_user_func_array($action, $params);
                }
                return;
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }
}
