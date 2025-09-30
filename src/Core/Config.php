<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

use Dotenv\Dotenv;

class Config
{
    protected static array $env = [];
    protected static array $custom = [];

    public static function load(string $basePath): void
    {
        // Load .env only once
        if (empty(self::$env)) {
            $dotenv = Dotenv::createImmutable($basePath);
            //            $dotenv->load();
            $vars = $dotenv->load();

            //            self::$env = $_ENV;
            self::$env = $vars;
        }
    }

    /**
     * @description Add custom config values
     *
     * @example Config::set('foo', 'bar');
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public static function set(string $key, mixed $value): void
    {
        self::$custom[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): ?string
    {
        if (array_key_exists($key, self::$custom)) {
            return self::$custom[$key];
        }

        return self::$env[$key] ?? $default;
    }

    public static function all(): array
    {
        return array_merge(self::$env, self::$custom);
    }
}
