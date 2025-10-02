<?php

declare(strict_types=1);

namespace ThinkHuge\Policies;

use ThinkHuge\Models\UserModel;

class UserPolicy extends BasePolicy
{
    public function __construct(?UserModel $user)
    {
        parent::__construct($user, 'auth');
    }

    public function create(): void
    {
    }

    public function find(): void
    {
    }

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
