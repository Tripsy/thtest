<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\Request;
use ThinkHuge\Core\Response;
use ThinkHuge\Core\View;
use ThinkHuge\Enums\HttpStatus;

class UserController
{
    public function find()
    {
        //        $users = User::all();

        $users = [
            ['name' => 'Alice'],
            ['name' => 'Bob']
        ];

        $content = View::render('user.find', [
            'users' => $users
        ]);

        return Response::html($content, HttpStatus::OK);
    }

    public function view(Request $request, int $id): Response
    {
        dump($request->all());

        $content = View::render('user.view');

        return Response::html($content, HttpStatus::OK);
    }

    public function create()
    {
        echo View::render('user.create');
    }

    public function edit()
    {
        echo View::render('user.update');
    }
}
