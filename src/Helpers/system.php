<?php

declare(strict_types=1);

use ThinkHuge\Core\Config;
use ThinkHuge\Core\Router;

function config(string $key, $default = null): ?string
{
    return Config::get($key, $default);
}

function url(string $route, array $params = [], bool $absolute = false, array $query = []): string
{
    $url = Router::link($route, $params, $absolute);

    if ($query) {
        $url .= '?' . http_build_query($query);
    }

    return $url;
}
