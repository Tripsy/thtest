<?php

declare(strict_types=1);

namespace ThinkHuge\Enums;

trait EnumTrait
{
    public static function values(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
