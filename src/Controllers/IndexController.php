<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\Request;
use ThinkHuge\Core\Response;
use ThinkHuge\Core\View;

class IndexController
{
    /**
     * @throws \Exception
     */
    public function index(Request $request): Response
    {
        return Response::html(View::render('index.index'));
    }
}
