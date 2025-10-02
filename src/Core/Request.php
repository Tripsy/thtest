<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

use ThinkHuge\Models\UserModel;

class Request
{
    private static ?self $instance = null;

    private array $query;
    private array $post;
    private array $server;
    private array $cookies;
    private array $headers;
    private string $method;
    private string $uri;
    private string $body;
    private ?UserModel $user;

    private function __construct()
    {
        $this->query = $_GET ?? [];
        $this->post = $_POST ?? [];
        $this->server = $_SERVER ?? [];
        $this->cookies = $_COOKIE ?? [];
        $this->headers = $this->extractHeaders();
        $this->method = $this->determineMethod();
        $this->uri = $this->determineUri();
        $this->body = file_get_contents('php://input') ?: '';
        $this->user = null;
    }

    /**
     * Get the singleton instance
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Create Request from globals (factory method)
     */
    public static function createFromGlobals(): self
    {
        return new self();
    }

    /**
     * Get all query parameters
     */
    public function query(): array
    {
        return $this->query;
    }

    /**
     * Get query parameter by key
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    /**
     * Get all POST parameters
     */
    public function post(): array
    {
        return $this->post;
    }

    /**
     * Get POST parameter by key
     */
    public function input(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $default;
    }

    /**
     * Get JSON input from request body
     */
    public function json(string $key = null, mixed $default = null): mixed
    {
        $data = json_decode($this->body, true) ?? [];

        if ($key === null) {
            return $data;
        }

        return $data[$key] ?? $default;
    }

    /**
     * Get all input (POST + JSON)
     */
    public function all(): array
    {
        if ($this->isJson()) {
            return array_merge($this->query, $this->json());
        }

        return array_merge($this->query, $this->post);
    }

    /**
     * Get parameter from any source (query, post, json)
     */
    public function param(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    /**
     * Get request method
     */
    public function method(): string
    {
        return $this->method;
    }

    /**
     * Check if method matches
     */
    public function isMethod(string $method): bool
    {
        return strtoupper($this->method) === strtoupper($method);
    }

    /**
     * Get request URI
     */
    public function uri(): string
    {
        return $this->uri;
    }

    /**
     * Get request path (without query string)
     */
    public function path(): string
    {
        return parse_url($this->uri, PHP_URL_PATH) ?? '/';
    }

    /**
     * Get request body
     */
    public function body(): string
    {
        return $this->body;
    }

    /**
     * Get all headers
     */
    public function headers(): array
    {
        return $this->headers;
    }

    /**
     * Get specific header
     */
    public function header(string $key, string $default = null): ?string
    {
        $key = strtoupper(str_replace('-', '_', $key));

        return $this->headers[$key] ?? $default;
    }

    /**
     * Check if request is AJAX
     */
    public function isAjax(): bool
    {
        return $this->header('X-Requested-With') === 'XMLHttpRequest';
    }

    /**
     * Check if request expects JSON
     */
    public function expectsJson(): bool
    {
        return $this->header('Accept') === 'application/json' || $this->isAjax();
    }

    /**
     * Check if request contains JSON
     */
    public function isJson(): bool
    {
        return $this->header('Content-Type') === 'application/json';
    }

    /**
     * Get client IP address
     */
    public function ip(): string
    {
        return $this->server['HTTP_CLIENT_IP']
            ?? $this->server['HTTP_X_FORWARDED_FOR']
            ?? $this->server['REMOTE_ADDR']
            ?? '127.0.0.1';
    }

    /**
     * Get user agent
     */
    public function userAgent(): string
    {
        return $this->header('User-Agent') ?? '';
    }

    /**
     * Check if request is secure (HTTPS)
     */
    public function isSecure(): bool
    {
        return (!empty($this->server['HTTPS']) && $this->server['HTTPS'] !== 'off')
            || ($this->server['SERVER_PORT'] ?? null) == 443;
    }

    /**
     * Get scheme (http/https)
     */
    public function scheme(): string
    {
        return $this->isSecure() ? 'https' : 'http';
    }

    /**
     * Get host
     */
    public function host(): string
    {
        return $this->server['HTTP_HOST'] ?? 'localhost';
    }

    /**
     * Get full URL
     */
    public function url(): string
    {
        return $this->scheme() . '://' . $this->host() . $this->uri();
    }

    /**
     * Get base URL
     */
    public function baseUrl(): string
    {
        return $this->scheme() . '://' . $this->host();
    }

    /**
     * Extract headers from server variables
     */
    private function extractHeaders(): array
    {
        $headers = [];

        foreach ($this->server as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $headers[substr($key, 5)] = $value;
            } elseif (in_array($key, ['CONTENT_TYPE', 'CONTENT_LENGTH'])) {
                $headers[$key] = $value;
            }
        }

        return $headers;
    }

    /**
     * Determine request method (handles method override)
     */
    private function determineMethod(): string
    {
        $method = $this->server['REQUEST_METHOD'] ?? 'GET';

        // Handle method override for PUT, PATCH, DELETE
        if ($method === 'POST') {
            $override = $this->post['_method'] ?? $this->header('X-HTTP-Method-Override');

            if ($override && in_array(strtoupper($override), ['PUT', 'PATCH', 'DELETE'])) {
                return strtoupper($override);
            }
        }

        return strtoupper($method);
    }

    /**
     * Determine request URI
     */
    private function determineUri(): string
    {
        return $this->server['REQUEST_URI'] ?? '/';
    }

    /**
     * Get all cookies
     */
    public function cookies(): array
    {
        return $this->cookies;
    }

    /**
     * Get a specific cookie by name
     */
    public function cookie(string $name, mixed $default = null): mixed
    {
        return $this->cookies[$name] ?? $default;
    }

    public function setUser($user): void
    {
        $this->user = $user;
    }

    public function getUser(): ?UserModel
    {
        return $this->user;
    }
}
