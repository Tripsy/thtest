<?php

declare(strict_types=1);

namespace ThinkHuge\Enums;

enum TransactionType: string
{
    use EnumTrait;

    case CREDIT = 'credit';
    case DEBIT = 'debit';
}
