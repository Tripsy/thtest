<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ThinkHuge\Core\Config;
use ThinkHuge\Core\Container;
use ThinkHuge\Core\Request;
use ThinkHuge\Core\Router;

try {
    // Setup config
    Config::load(__DIR__ . '/..');

    $request = Request::createFromGlobals();
    //    $request->setSomething('value');

    $container = new Container();
    $container->instance(Request::class, $request);
    //    $container->instance(UserRepository::class, DatabaseUserRepository::class);
    //    $container->bind(Logger::class, FileLogger::class, true);

    Router::setContainer($container);

    // Define routes
    Router::get('/', [\ThinkHuge\Controllers\IndexController::class, 'index'])->name('index');

    Router::get('/user', [\ThinkHuge\Controllers\UserController::class, 'find'])->name('user.find');
    Router::get('/user/{id}', [\ThinkHuge\Controllers\UserController::class, 'view'])->name('user.view');
    Router::get('/user/create', [\ThinkHuge\Controllers\UserController::class, 'create'])->name('user.create');
    Router::get('/user/update/{id}', [\ThinkHuge\Controllers\UserController::class, 'edit'])->name('user');

    Router::post('/api/user', [\ThinkHuge\Controllers\UserApiController::class, 'create'])
        ->name('api.user.create')
        ->withMiddleware(\ThinkHuge\Middlewares\AuthMiddleware::class);

    Router::get('/api/user/{id}', [\ThinkHuge\Controllers\UserApiController::class, 'read'])->name('api.user.read');

    Router::put('/api/user/{id}', [\ThinkHuge\Controllers\UserApiController::class, 'update'])
        ->name('api.user.update')
        ->withMiddleware(\ThinkHuge\Middlewares\AuthMiddleware::class);

    Router::delete('/api/user/{id}', [\ThinkHuge\Controllers\UserApiController::class, 'delete'])
        ->name('api.user.delete')
        ->withMiddleware(\ThinkHuge\Middlewares\AuthMiddleware::class);

    Router::get('/login', [\ThinkHuge\Controllers\AuthController::class, 'login'])->name('auth.login');
    Router::get('/logout', [\ThinkHuge\Controllers\AuthController::class, 'logout'])->name('auth.logout');

    Router::get('/api/login', [\ThinkHuge\Controllers\AuthApiController::class, 'login'])->name('api.auth.login');
    Router::get('/api/logout', [\ThinkHuge\Controllers\AuthApiController::class, 'logout'])->name('api.auth.logout');

    // Dispatch current request
    Router::dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);

    dump(Config::all());
    //    dump(Router::link('user.find', [], true));
    //    dump(Router::link('user.view', [], true));
} catch (\Exception $e) {
    dump($e->getMessage());
    dd($e->getTrace());
}

//after me, there shall be no more
