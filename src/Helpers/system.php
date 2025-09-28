<?php

declare(strict_types=1);

use ThinkHuge\Core\Config;

function config(string $key, $default = null): ?string
{
    return Config::get($key, $default);
}
