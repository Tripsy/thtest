<?php

declare(strict_types=1);

namespace ThinkHuge\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case CLIENT = 'client';
}
