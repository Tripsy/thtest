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
//
//    public function create(): void
//    {
//    }

//    /**
//     * @throws PolicyException
//     */
//    public function edit(): void
//    {
//        if (!$this->isAuthenticated()) {
//            throw new PolicyException('not_implemented', 500);
//        }
//    }
}
