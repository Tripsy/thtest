<?php

declare(strict_types=1);

namespace ThinkHuge\Policies;

use ThinkHuge\Exceptions\PolicyException;
use ThinkHuge\Models\UserModel;

class BalancePolicy extends BasePolicy
{
    public function __construct(?UserModel $user)
    {
        parent::__construct($user, 'auth');
    }

    public function find(): void
    {
    }

    /**
     * @throws PolicyException
     */
    public function create(): void
    {
        if (!$this->isAdmin()) {
            throw new PolicyException('authorized_only_for_admin', 403);
        }
    }
}
