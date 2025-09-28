<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\View;

class UserController
{
    public function index()
    {
//        $users = User::all();

        $users = [
            ['name' => 'Alice'],
            ['name' => 'Bob']
        ];

        echo View::render('users.index', [
            'users' => $users
        ]);
    }
}
