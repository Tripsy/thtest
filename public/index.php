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

    // Set middleware
    Router::middleware([
        \ThinkHuge\Middlewares\AuthMiddleware::class
    ]);

    // Define routes
    Router::get('/', [\ThinkHuge\Controllers\IndexController::class, 'index'])->name('index');

    Router::get('/user', [\ThinkHuge\Controllers\UserController::class, 'find'])->name('user.find');
    Router::get('/user/{id}', [\ThinkHuge\Controllers\UserController::class, 'view'])->name('user.view')->constraint('id', '[0-9]+');
    Router::get('/user/create', [\ThinkHuge\Controllers\UserController::class, 'create'])->name('user.create');
    //    Router::get('/user/update/{id}', [\ThinkHuge\Controllers\UserController::class, 'edit'])->name('user.edit');

    Router::get('/api/user/find', [\ThinkHuge\Controllers\UserApiController::class, 'find'])->name('api.user.find');
    Router::post('/api/user', [\ThinkHuge\Controllers\UserApiController::class, 'create'])->name('api.user.create');
    //    Router::get('/api/user/{id}', [\ThinkHuge\Controllers\UserApiController::class, 'read'])->name('api.user.read');
    //    Router::put('/api/user/{id}', [\ThinkHuge\Controllers\UserApiController::class, 'update'])->name('api.user.update');
    //    Router::delete('/api/user/{id}', [\ThinkHuge\Controllers\UserApiController::class, 'delete'])->name('api.user.delete');

    Router::get('/login', [\ThinkHuge\Controllers\AuthController::class, 'login'])->name('auth.login');
    Router::get('/logout', [\ThinkHuge\Controllers\AuthController::class, 'logout'])->name('auth.logout');

    Router::post('/api/login', [\ThinkHuge\Controllers\AuthApiController::class, 'login'])->name('api.auth.login');
    Router::post('/api/logout', [\ThinkHuge\Controllers\AuthApiController::class, 'logout'])->name('api.auth.logout');

    Router::get('/balance', [\ThinkHuge\Controllers\BalanceController::class, 'find'])->name('balance.find');
    Router::get('/balance/create', [\ThinkHuge\Controllers\BalanceController::class, 'create'])->name('balance.create');

    Router::post('/api/balance', [\ThinkHuge\Controllers\BalanceApiController::class, 'create'])->name('api.balance.create');

    // Dispatch current request
    Router::dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
} catch (\Exception $e) {

    // TODO
    dump($e->getMessage());
    dd($e->getTrace());
}

// After me, there shall be no more
