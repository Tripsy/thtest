<?php

declare(strict_types=1);

namespace ThinkHuge\Middlewares;

use ThinkHuge\Core\Middleware;
use ThinkHuge\Core\Request;
use ThinkHuge\Core\Response;
use ThinkHuge\Enums\HttpStatus;

class CorsMiddleware implements Middleware
{
    public function handle(Request $request, \Closure $next): Response
    {
        // For preflight requests
        if ($request->isMethod('OPTIONS')) {
            return new Response('', HttpStatus::OK, [
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
                'Access-Control-Allow-Headers' => 'Content-Type, Authorization'
            ]);
        }

        $response = $next($request);

        // Add CORS headers to the response
        $response->setHeader('Access-Control-Allow-Origin', '*');
        $response->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization');

        return $response;
    }
}
