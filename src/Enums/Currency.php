<?php

declare(strict_types=1);

namespace ThinkHuge\Enums;

enum Currency: string
{
    use EnumTrait;

    case USD = '$';
    case EUR = 'EUR';
    case RON = 'RON';
}
