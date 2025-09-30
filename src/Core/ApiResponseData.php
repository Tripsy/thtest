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
     * @description Set `key` value in $this->result
     *
     * @throws \Exception
     */
    private function set(string $key, mixed $value): void
    {
        if (array_key_exists($key, $this->result)) {
            $this->result[$key] = $value;
        } else {
            throw new \Exception('Invalid `ApiResponse` key: ' . $key);
        }
    }

    /**
     * @description Get `key` value from $this->result
     */
    private function get(string $key, mixed $default = null): mixed
    {
        return $this->result[$key] ?? $default;
    }

    /**
     * @description Shortcut method used to set `success`
     *
     * @throws \Exception
     */
    public function success(bool $value = true): self
    {
        $this->set('success', $value);

        return $this;
    }

    /**
     * @description Shortcut method used to set `success`
     *
     * @throws \Exception
     */
    public function message(string $value): self
    {
        $this->set('message', $value);

        return $this;
    }

    /**
     * @description Shortcut method used to set `errors`
     *
     * @throws \Exception
     */
    public function errors(array $value): self
    {
        $this->set('errors', $value);

        return $this;
    }

    /**
     * @description Push message to `errors` key
     */
    public function pushError(string $value, ?string $key = null): self
    {
        $this->result['errors'][$key] = $value;

        return $this;
    }

    /**
     * @description Shortcut method used to set `data`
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
     * @description Shortcut method used to set `meta`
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
