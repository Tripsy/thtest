<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

use eftec\bladeone\BladeOne;
use ThinkHuge\Policies\AuthPolicy;

class View
{
    protected static ?BladeOne $blade = null;

    protected static ?AuthPolicy $authPolicy = null;

    public static function getEngine(): BladeOne
    {
        if (!self::$blade) {
            self::$blade = new BladeOne(
                __DIR__ . '/../../resources/views',
                __DIR__ . '/../../cache'
            );
        }

        self::$authPolicy = new AuthPolicy(Request::getInstance()->getUser());

        self::$blade->share('auth', self::$authPolicy);

        return self::$blade;
    }

    /**
     * @throws \Exception
     */
    public static function render(string $template, array $data = []): string
    {
        return self::getEngine()->run($template, $data);
    }
}
