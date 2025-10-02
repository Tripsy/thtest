<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

class Router
{
    protected static ?self $instance = null;
    protected static Container $container;

    protected array $middlewares = [];

    protected array $routes = [];
    protected array $routeMiddlewares = [];
    protected array $routeConstraints = [];
    protected array $namedRoutes = [];

    private function __construct()
    {
    }

    public function addRoute(string $method, string $uri, callable|array $action): void
    {
        $this->routes[$method][$uri] = $action;
    }

    public function addRouteMiddleware(string $method, string $uri, string $middleware): void
    {
        if (isset($this->routes[$method][$uri])) {
            $this->routeMiddlewares[$method][$uri][] = $middleware;
        }
    }

    public function addRouteConstraint(string $method, string $uri, string $param, string $constraint): void
    {
        if (isset($this->routes[$method][$uri])) {
            $this->routeConstraints[$method][$uri][$param] = $constraint;
        }
    }

    public function setRouteName(string $method, string $uri, string $name): void
    {
        if (isset($this->routes[$method][$uri])) {
            $this->namedRoutes[$name] = [
                'method' => $method,
                'uri' => $uri,
            ];
        }
    }

    public static function setContainer(Container $container): void
    {
        self::$container = $container;
    }

    public static function getContainer(): Container
    {
        if (!isset(self::$container)) {
            self::$container = new Container();
        }
        return self::$container;
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public static function get(string $uri, callable|array $action): RouteBuilder
    {
        return self::getInstance()->buildRoute('GET', $uri, $action);
    }

    public static function post(string $uri, callable|array $action): RouteBuilder
    {
        return self::getInstance()->buildRoute('POST', $uri, $action);
    }

    public static function delete(string $uri, callable|array $action): RouteBuilder
    {
        return self::getInstance()->buildRoute('DELETE', $uri, $action);
    }

    public static function put(string $uri, callable|array $action): RouteBuilder
    {
        return self::getInstance()->buildRoute('PUT', $uri, $action);
    }

    public static function patch(string $uri, callable|array $action): RouteBuilder
    {
        return self::getInstance()->buildRoute('PATCH', $uri, $action);
    }

    private function buildRoute(string $method, string $uri, callable|array $action): RouteBuilder
    {
        return (new RouteBuilder($method, $uri, $action));
    }

    /**
     * Add global middleware
     * @example Router::middleware([CorsMiddleware::class, LoggingMiddleware::class])
     *
     * @param string|array $middleware
     * @return void
     */
    public static function middleware(string|array $middleware): void
    {
        $instance = self::getInstance();

        if (is_array($middleware)) {
            $instance->middlewares = array_merge($instance->middlewares, $middleware);
        } else {
            $instance->middlewares[] = $middleware;
        }
    }

    public static function getBaseUrl(): string
    {
        return rtrim((string)Config::get('APP_URL'), '/');
    }

    /**
     * Generate route link
     * @example Router::link('user.update', ['id' => 1]);
     *
     * @param string $name
     * @param array $params
     * @param bool $url
     * @return string
     */
    public static function link(string $name, array $params = [], bool $url = false): string
    {
        $instance = self::getInstance();

        if (!isset($instance->namedRoutes[$name])) {
            throw new \InvalidArgumentException("Route '$name' not found");
        }

        $result = $instance->namedRoutes[$name]['uri'];

        $result = preg_replace_callback('/\{(\w+)}/', function ($matches) use ($name, $params) {
            $key = $matches[1];

            if (!array_key_exists($key, $params)) {
                throw new \InvalidArgumentException("Missing parameter '$key' for route '$name'");
            }

            return urlencode((string)$params[$key]);
        }, $result);

        if ($url) {
            $result = self::getBaseUrl() . $result;
        }

        return $result;
    }

    /**
     * @throws \Exception
     */
    public static function dispatch(string $uri, string $method): void
    {
        $instance = self::getInstance();

        $method = strtoupper($method);

        //        dump($instance->routes);

        if (!isset($instance->routes[$method])) {
            throw new \Exception('Method not allowed (eg: ' . $method . ')', 405);
        }

        $uri = parse_url($uri, PHP_URL_PATH) ?? '/';
        $uri = rtrim($uri, '/');
        $uri = $uri === '' ? '/' : $uri;

        // Match exact route
        if (isset($instance->routes[$method][$uri])) {
            $action = $instance->routes[$method][$uri];

            $instance->executeAction($action, [], $instance->getRouteMiddlewares($uri, $method));
            return;
        }

        foreach ($instance->routes[$method] as $route => $action) {
            // Convert route pattern to regex
            $pattern = $instance->buildRoutePattern($route, $instance->routeConstraints[$method][$route] ?? []);

            if (preg_match($pattern, $uri, $matches)) {
                // Extract named parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                $instance->executeAction($action, $params, $instance->getRouteMiddlewares($route, $method));
                return;
            }
        }

        throw new \Exception('Route not found (eg: ' . $method . ' ' . $uri . ')', 404);
    }

    /**
     * Convert route pattern to regex (eg: /user/{id} => #^\/user\/(?P<id>[^\/]+)$#)
     *
     * @param string $route
     * @param array $constraints
     * @return string
     */
    private function buildRoutePattern(string $route, array $constraints = []): string
    {
        // Normalize route - remove trailing slash
        $route = rtrim($route, '/');
        $route = $route === '' ? '/' : $route;

        // Convert {param} to named capture groups
        //        $pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)}/', '(?P<$1>[^/]+)', $route);

        $pattern = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)}/', function ($matches) use ($constraints) {
            $param = $matches[1];
            $paramPattern = $constraints[$param] ?? '[^/]+';
            return "(?P<{$param}>{$paramPattern})";
        }, $route);

        // Escape forward slashes and anchor the pattern
        return '#^' . str_replace('/', '\/', $pattern) . '$#';
    }

    private function getRouteMiddlewares(string $route, string $method): array
    {
        return $this->routeMiddlewares[$method][$route] ?? [];
    }

    /**
     * Resolve parameters, execute middlewares, execute action (ensure response is returned)
     *
     * @throws \Exception
     */
    private function executeAction(callable|array $action, array $params = [], array $routeMiddlewares = []): void
    {
        $container = self::getContainer();

        // Create the final handler
        $handler = function (Request $request) use ($action, $params, $container): Response {
            // Resolve method parameters including Request
            $args = $this->resolveArgs($action, $params, $container, $request);

            if (is_array($action)) {
                [$class, $method] = $action;

                // Resolve controller through container
                $controller = $container->make($class);

                $result = call_user_func_array([$controller, $method], $args);
            } elseif (is_callable($action)) {
                $result = call_user_func_array($action, $args);
            } else {
                throw new \Exception('Invalid route action');
            }

            return $this->ensureResponse($result);
        };

        // Combine global and route-specific middlewares
        $allMiddlewares = array_merge($this->middlewares, $routeMiddlewares);

        $request = Request::getInstance();

        // Wrap with middlewares
        $response = $this->executeMiddlewares($request, $allMiddlewares, $handler);

        // Send the response
        $response->output();
    }

    /**
     * Ensure the result is a Response object
     * @throws \Exception
     */
    private function ensureResponse(mixed $result): Response
    {
        if ($result instanceof Response) {
            return $result;
        }

        throw new \Exception('Route action must return a Response object');
    }

    /**
     * Execute the middleware stack
     *
     * @throws \Exception
     */
    private function executeMiddlewares(Request $request, array $middlewares, \Closure $handler): Response
    {
        // If no middlewares, just execute the handler
        if (empty($middlewares)) {
            return $handler($request);
        }

        // Create the middleware pipeline
        $next = $handler;

        foreach (array_reverse($middlewares) as $middleware) {
            $next = function (Request $request) use ($middleware, $next) {
                $middlewareInstance = $this->resolveMiddleware($middleware);

                return $middlewareInstance->handle($request, $next);
            };
        }

        return $next($request);
    }

    /**
     * Resolve middleware instance
     * @throws \Exception
     */
    private function resolveMiddleware(string $middleware): Middleware
    {
        $container = self::getContainer();

        return $container->make($middleware);
    }

    /**
     * @throws \ReflectionException
     * @throws \Exception
     */
    private function resolveArgs(
        callable|array $action,
        array          $routeParams,
        Container      $container,
        Request        $request
    ): array {
        $reflection = is_array($action)
            ? new \ReflectionMethod($action[0], $action[1])
            : new \ReflectionFunction($action);

        $parameters = [];

        foreach ($reflection->getParameters() as $parameter) {
            $paramName = $parameter->getName();
            $paramType = $parameter->getType();

            // Inject Request object if type-hinted
            if ($paramType && $paramType->getName() === Request::class) {
                $parameters[] = $request;
            }
            // Route parameters
            elseif (array_key_exists($paramName, $routeParams)) {
                $value = $routeParams[$paramName];

                // Cast to appropriate type based on parameter type hint
                if ($paramType && $paramType->isBuiltin()) {
                    $typeName = $paramType->getName();
                    $value = match ($typeName) {
                        'int' => (int)$value,
                        'float' => (float)$value,
                        'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
                        'string' => (string)$value,
                        default => $value
                    };
                }

                $parameters[] = $value;
            } // Type-hinted dependencies (including union types)
            elseif ($paramType) {
                if ($paramType instanceof \ReflectionUnionType) {
                    // Handle union types - try to resolve the first available class
                    foreach ($paramType->getTypes() as $type) {
                        if (!$type->isBuiltin() && class_exists($type->getName())) {
                            try {
                                $parameters[] = $container->make($type->getName());
                                break;
                            } catch (\Exception) {
                                // Try next type in union
                                continue;
                            }
                        }
                    }
                } elseif (!$paramType->isBuiltin()) {
                    // Handle single class type
                    $className = $paramType->getName();

                    try {
                        $parameters[] = $container->make($className);
                    } catch (\Exception) {
                        // Fall through to default value check at the end
                    }
                }
            }

            // If parameter wasn't resolved by any of the above cases, check for default value
            if (count($parameters) <= $parameter->getPosition()) {
                if ($parameter->isDefaultValueAvailable()) {
                    $parameters[] = $parameter->getDefaultValue();
                } else {
                    throw new \Exception("Cannot resolve parameter: $paramName");
                }
            }
        }

        return $parameters;
    }
}
