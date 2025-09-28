<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

use Jenssegers\Blade\Blade;

class View
{
    protected static Blade $blade;

    public static function getEngine(): Blade
    {
        if (!self::$blade) {
            self::$blade = new Blade(
                __DIR__ . '/../../resources/views',
                __DIR__ . '/../../cache'
            );
        }

        return self::$blade;
    }

    public static function render(string $template, array $data = []): string
    {
        return self::getEngine()->render($template, $data);
    }
}
