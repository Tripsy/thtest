<?php

declare(strict_types=1);

namespace ThinkHuge\Core;

interface Middleware
{
    public function handle(Request $request, \Closure $next): Response;
}
