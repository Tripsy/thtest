<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ThinkHuge\Core\Config;
use ThinkHuge\Core\Router;

// Setup config
Config::load(__DIR__ . '/..');

// Init router
$router = new Router();

// Define routes
$router->get('/', [\ThinkHuge\Controllers\IndexController::class, 'index']);

$router->get('/user', [\ThinkHuge\Controllers\UserController::class, 'index']);
$router->get('/user/{id}', [\ThinkHuge\Controllers\UserController::class, 'read']);
$router->post('/user', [\ThinkHuge\Controllers\UserController::class, 'create']);
$router->put('/user/{id}', [\ThinkHuge\Controllers\UserController::class, 'update']);
$router->delete('/user/{id}', [\ThinkHuge\Controllers\UserController::class, 'delete']);

// Dispatch current request
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);

////init vars
//$CFG = array();
//
////load -> settings
////require_once 'settings.init.php';
//require_once 'settings.local.php';
//
////load -> helper
//require_once $CFG['path']['config'].'/helper.inc.php';
//
////handle error
//register_shutdown_function(function()
//{
//    //vars
//    $error = error_get_last();
//
//    //condition
//    if ($error && in_array($error['type'], array(1, 4, 16))) //http://php.net/manual/ro/errorfunc.constants.php
//    {
//        //vars
//        $content = array(
//            'Server' => array(
//                'site'        => var_server('HTTP_HOST'),
//                'request_uri' => var_server('REQUEST_URI')
//            ),
//            'Code'   => $error['type'],
//            'File'   => '<span style="font-weight: bold; color: #ff6600">'.$error['file'].'</span>',
//            'Line'   => '<span style="font-weight: bold; color: #ff6600">'.$error['line'].'</span>',
//            'Error'  => '<span style="font-weight: bold; color: #ff6600">'.$error['message'].'</span>',
//        );
//
//        $content = '<pre>'.print_r($content, true).'</pre>';
//
//        //email
//        err_email($content);
//    }
//});
//
////load -> library
//require_once $CFG['path']['library'].'/Core/AutoLoader.class.php';
//require_once $CFG['path']['library'].'/Core/System.class.php';
//
////system -> init
//$system = new \Core\System($CFG);
//
////system -> render
//$system->render();

echo 'test';

//after me, there shall be no more
