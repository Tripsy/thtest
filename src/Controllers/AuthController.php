<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\Config;
use ThinkHuge\Core\Request;
use ThinkHuge\Core\Response;
use ThinkHuge\Core\View;
use ThinkHuge\Enums\HttpStatus;
use ThinkHuge\Models\AuthModel;
use ThinkHuge\Policies\AuthPolicy;

class AuthController
{
    /**
     * @throws \Exception
     */
    public function login(Request $request): Response
    {
        $policy = new AuthPolicy($request->getUser());

        $policy->login();

        $content = View::render('auth.login', [
            'isAuthOperation' => true
        ]);

        return Response::html($content, HttpStatus::OK);
    }

    /**
     * @throws \Exception
     */
    public function logout(Request $request): Response
    {
        $policy = new AuthPolicy($request->getUser());

        $policy->logout();

        $authModel = new AuthModel();

        $authModel->attachJwtTokenData($request);

        $activeToken = $authModel->getActiveToken();

        if ($activeToken) {
            $authModel->delete();
        }

        $content = View::render('auth.logout', [
            'isAuthOperation' => true
        ]);

        return Response::create()
            ->withCookie(
                Config::get('AUTH_TOKEN'),
                '',
                -1800,
                '/',
                '',
                false,
                true,
                'Strict'
            )
            ->isHtml($content)
            ->setStatusCode(HttpStatus::OK);
    }
}
