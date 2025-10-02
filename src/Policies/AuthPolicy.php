<?php

declare(strict_types=1);

namespace ThinkHuge\Policies;

use ThinkHuge\Exceptions\PolicyException;
use ThinkHuge\Models\UserModel;

class AuthPolicy extends BasePolicy
{
    public function __construct(?UserModel $user)
    {
        parent::__construct($user, 'auth');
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
