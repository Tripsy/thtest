<?php

declare(strict_types=1);

/**
 * @throws Exception
 */
function createFutureDate(int $seconds): DateTime
{
    if ($seconds <= 0) {
        throw new InvalidArgumentException('Seconds should be a positive number greater than 0');
    }

    $currentDate = new DateTime();

    $interval = new DateInterval('PT' . $seconds . 'S');
    $currentDate->add($interval);

    return $currentDate;
}
