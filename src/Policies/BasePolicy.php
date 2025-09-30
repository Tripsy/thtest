<?php

declare(strict_types=1);

namespace ThinkHuge\Policies;

use ThinkHuge\Core\Request;
use ThinkHuge\Enums\UserRole;

abstract class BasePolicy
{
    protected string $model;

    public readonly ?int $userId;
    public readonly ?UserRole $userRole;

    public function __construct(Request $request, string $model)
    {
        $this->model = $model;
        $this->userId = $request->getUser()?->id;
        $this->userRole = UserRole::from($request->getUser()->role);
    }

    public function isAuthenticated(): bool
    {
        return $this->userId !== null;
    }

    public function isClient(): bool
    {
        return $this->userRole === UserRole::CLIENT;
    }

    public function isAdmin(): bool
    {
        return $this->userRole === UserRole::ADMIN;
    }
}
