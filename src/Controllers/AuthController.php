<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\Response;
use ThinkHuge\Core\View;
use ThinkHuge\Enums\HttpStatus;

class AuthController
{
    /**
     * @throws \Exception
     */
    public function login(): Response
    {
        $content = View::render('auth.login');

        return Response::html($content, HttpStatus::OK);
    }

    /**
     * @throws \Exception
     */
    public function logout(): Response
    {
        $content = View::render('auth.logout');

        return Response::html($content, HttpStatus::OK);
    }
}
