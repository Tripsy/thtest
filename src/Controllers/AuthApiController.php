<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\ApiResponseData;
use ThinkHuge\Core\Response;
use ThinkHuge\Enums\HttpStatus;

class AuthApiController
{
    /**
     * @throws \Exception
     */
    public function login(): Response
    {
        // TODO
        // 1. Check if user is authenticated
        // 1.1 If user is authenticated return error => redirect
        // 2. Validate data
        // 3. Check if user exists
        // 4. Attempt to log in user
        // 5. On success set cookie
        // 6. Return response

        $data = ApiResponseData::create()
            ->success()
            ->message('User logged in successfully');

        return Response::json($data(), HttpStatus::OK);
    }

    /**
     * @throws \Exception
     */
    public function logout(): Response
    {
        // TODO
        // 1. Check if user is authenticated
        // 1.1 If user is not authenticated return error
        // 2. Attempt to log out user
        // 3. On success remove cookie
        // 4. Return response

        $data = ApiResponseData::create()
            ->success()
            ->message('User logged out successfully');

        return Response::json($data(), HttpStatus::OK);
    }
}
