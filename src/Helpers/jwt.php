<?php

declare(strict_types=1);

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use ThinkHuge\Core\Config;

function jwtPayload(string $jwtAudience, DateTime $expireDate, array $data): array
{
    return [
        'iss' => Config::get('APP_NAME'),
        'aud' => $jwtAudience,
        'iat' => time(),
        'exp' => $expireDate->getTimestamp(),
        'sub' => json_encode($data),
    ];
}

function jwtEncode(array $payload, string $secret): string
{
    return JWT::encode($payload, $secret, Config::get('JWT_ALGORITHM', 'HS256'));
}

function jwtDecode(string $jwt, string $secret): object
{
    $secretKey = new Key($secret, Config::get('JWT_ALGORITHM', 'HS256'));

    return JWT::decode($jwt, $secretKey);
}
