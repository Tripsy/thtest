<?php

declare(strict_types=1);

namespace ThinkHuge\Policies;

use ThinkHuge\Core\Request;
use ThinkHuge\Exceptions\PolicyException;

class AuthPolicy extends BasePolicy
{
    public function __construct(Request $request, string $model)
    {
        parent::__construct($request, $model);
    }

    /**
     * @throws PolicyException
     */
    public function login(): void
    {
        if ($this->isAuthenticated()) {
            throw new PolicyException('already_logged_in', 406);
        }
    }

    /**
     * @throws PolicyException
     */
    public function logout(): void
    {
        if (!$this->isAuthenticated()) {
            throw new PolicyException('not_logged_in', 401);
        }
    }
}
