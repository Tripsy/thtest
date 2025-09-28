<?php

declare(strict_types=1);

namespace ThinkHuge\Controllers;

use ThinkHuge\Core\Response;
use ThinkHuge\Core\View;

class IndexController
{
    public function index(): void
    {
        Response::html(View::render('index.index'));
    }
}
