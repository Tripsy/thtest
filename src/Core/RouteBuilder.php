<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

class RouteBuilder
{
    private Router $instance;
    private string $method;
    private string $uri;
    private mixed $action;

    public function __construct(string $method, string $uri, mixed $action)
    {
        $this->instance = Router::getInstance();
        $this->method = $method;
        $this->uri = $uri;
        $this->action = $action;

        $this->instance->addRoute($this->method, $this->uri, $this->action);
    }

    public function constraint(string $param, string $pattern): self
    {
        $this->instance->addRouteConstraint($this->method, $this->uri, $param, $pattern);

        return $this;
    }

    /**
     * Add middleware to the last defined route
     *
     * @param string $middleware
     * @return $this
     * @example
     * ```
     * Router::get('/user/create', [UserController::class, 'create'])
     *      ->name('user.create')
     *      ->withMiddleware(AuthMiddleware::class);
     * ```
     */
    public function withMiddleware(string $middleware): self
    {
        $this->instance->addRouteMiddleware($this->method, $this->uri, $middleware);

        return $this;
    }

    /**
     * Add route name to the last defined route
     *
     * @example Router::get('/user/create', [UserController::class, 'create'])->name('user.create');
     *
     * @param string $name
     * @return self
     */
    public function name(string $name): self
    {
        $this->instance->setRouteName($this->method, $this->uri, $name);

        return $this;
    }
}
