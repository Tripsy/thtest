<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\Request;
use ThinkHuge\Core\Response;
use ThinkHuge\Core\View;
use ThinkHuge\Enums\HttpStatus;
use ThinkHuge\Enums\UserRole;
use ThinkHuge\Models\UserModel;
use ThinkHuge\Policies\UserPolicy;

class UserController
{
    /**
     * @throws \Exception
     */
    public function view(Request $request, int $id): Response
    {
        $user = (new UserModel())->getById($id);

        $content = View::render('user.view', [
            'user' => $user->toArray(['id', 'name', 'email', 'role', 'created_at', 'updated_at']),
        ]);

        return Response::html($content, HttpStatus::OK);
    }

    /**
     * @throws \Exception
     */
    public function create(Request $request): Response
    {
        $policy = new UserPolicy($request->getUser());

        $policy->create();

        $content = View::render('user.create', [
            'isAdmin' => $policy->isAdmin(),
            'roles' => UserRole::values()
        ]);

        return Response::html($content, HttpStatus::OK);
    }
}
