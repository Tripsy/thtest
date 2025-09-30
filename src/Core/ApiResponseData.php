<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

class ApiResponseData
{
    private array $result = [
        'success' => false,
        'message' => '',
        'errors' => [],
        'data' => [],
        'meta' => [],
    ];

    public function __construct()
    {
    }

    public static function create(): self
    {
        return new self();
    }

    /**
     * Set `key` value in $this->result
     */
    private function set(string $key, mixed $value): void
    {
        $this->result[$key] = $value;
    }

    /**
     * Get `key` value from $this->result
     */
    private function get(string $key, mixed $default = null): mixed
    {
        return $this->result[$key] ?? $default;
    }

    /**
     * Shortcut method used to set `success`
     */
    public function success(bool $value = true): self
    {
        $this->set('success', $value);

        return $this;
    }

    /**
     * Shortcut method used to set `success`
     */
    public function message(string $value): self
    {
        $this->set('message', $value);

        return $this;
    }

    /**
     * Shortcut method used to set `errors`
     */
    public function errors(array $value): self
    {
        $this->set('errors', $value);

        return $this;
    }

    /**
     * Push message to `errors` key
     */
    public function pushError(string $value, ?string $key = null): self
    {
        $this->result['errors'][$key] = $value;

        return $this;
    }

    /**
     * Shortcut method used to set `data`
     *
     * @throws \Exception
     */
    public function data(mixed $value): self
    {
        $this->set('data', $value);

        return $this;
    }

    /**
     * Push entry to `data` key
     */
    public function pushData(string $key, mixed $value): self
    {
        $this->result['data'][$key] = $value;

        return $this;
    }

    /**
     * Shortcut method used to set `meta`
     *
     * @throws \Exception
     */
    public function meta(mixed $value): self
    {
        $this->set('meta', $value);

        return $this;
    }

    /**
     * Push entry to `meta` key
     */
    public function pushMeta(string $key, mixed $value): self
    {
        $this->result['meta'][$key] = $value;

        return $this;
    }

    public function __invoke(): array
    {
        return $this->result;
    }
}
