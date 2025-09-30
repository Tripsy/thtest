<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\ApiResponseData;
use ThinkHuge\Core\Config;
use ThinkHuge\Core\Request;
use ThinkHuge\Core\Response;
use ThinkHuge\Core\Validator;
use ThinkHuge\Enums\HttpStatus;
use ThinkHuge\Exceptions\PolicyException;
use ThinkHuge\Models\AuthModel;
use ThinkHuge\Models\UserModel;
use ThinkHuge\Policies\AuthPolicy;

class AuthApiController
{
    /**
     * @throws \Exception
     */
    public function login(Request $request): Response
    {
        $policy = new AuthPolicy($request, 'auth');

        // Check if user is authenticated
        $policy->login();

        $requestData = [
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ];

        $responseData = ApiResponseData::create();

        $validator = Validator::make($requestData)
            ->required('email')
            ->email('email')
            ->password('password', 8);

        if ($validator->fails()) {
            $responseData->errors($validator->errors());

            return Response::json($responseData(), HttpStatus::BAD_REQUEST);
        }

        $userModel = new UserModel();

        $user = $userModel->rawSelectFirst('
            SELECT 
                id, password
            FROM ' . $userModel->getTable() . ' 
            WHERE 
                email = :email', [
            'email' => $requestData['email']
        ]);

        if (empty($user->id)) {
            $responseData->message('Invalid email or password (1)');

            return Response::json($responseData(), HttpStatus::UNAUTHORIZED);
        }

        if (password_verify($requestData['password'], $user->password)) {
            // TODO update failed login attempts

            $responseData->message('Invalid email or password (2)');

            return Response::json($responseData(), HttpStatus::UNAUTHORIZED);
        }

        // TODO check for active sessions

        try {
            $authModel = new AuthModel();
            $token = $authModel->setupAuth($request, $user->id);

            return Response::create()
                ->withCookie(
                    Config::get('AUTH_TOKEN'),
                    $token,
                    (int) Config::get('AUTH_EXPIRE'),
                    '/',
                    '',
                    false,
                    true,
                    'Strict'
                )
                ->json($responseData(), HttpStatus::OK);
        } catch (\Exception) {
            $responseData->message('Login failed');

            return Response::json($responseData(), HttpStatus::INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @throws PolicyException
     */
    public function logout(Request $request): Response
    {
        $policy = new AuthPolicy($request, 'auth');

        // Check if user is authenticated
        $policy->logout();

        try {
            $authModel = new AuthModel();

            $authModel->attachJwtTokenData($request);

            $activeToken = $authModel->getActiveToken();

            if ($activeToken) {
                $authModel->delete();
            }

            $responseData = ApiResponseData::create()
                ->message('Logout successful');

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
                ->json($responseData(), HttpStatus::OK);
        } catch (\Exception) {
            $responseData = ApiResponseData::create()
                ->message('Logout failed');

            return Response::json($responseData(), HttpStatus::INTERNAL_SERVER_ERROR);
        }
    }
}
