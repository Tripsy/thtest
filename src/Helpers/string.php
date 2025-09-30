<?php

declare(strict_types=1);

use Ramsey\Uuid\Uuid;

function uuid(): string
{
    return (string)Uuid::uuid4();
}
