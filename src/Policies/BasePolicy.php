<?php

declare(strict_types=1);

namespace ThinkHuge\Policies;

use ThinkHuge\Enums\UserRole;
use ThinkHuge\Models\UserModel;

abstract class BasePolicy
{
    protected string $model;

    public readonly ?int $userId;
    public readonly ?string $userName;
    public readonly ?UserRole $userRole;

    public function __construct(?UserModel $user, string $model)
    {
        $this->model = $model;
        $this->userId = $user?->id;
        $this->userName = $user?->name;
        $this->userRole = UserRole::tryFrom($user?->role ?? '');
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
