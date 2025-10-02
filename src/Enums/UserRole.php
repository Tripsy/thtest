<?php

declare(strict_types=1);

namespace ThinkHuge\Enums;

enum UserRole: string
{
    use EnumTrait;

    case ADMIN = 'admin';
    case CLIENT = 'client';
}
