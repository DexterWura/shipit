<?php

namespace App\Domains\User\Services;

use App\Domains\User\Interfaces\UserRepositoryInterface;
use App\Domains\User\Models\User;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $users
    ) {}

    public function getProfile(User $user): User
    {
        return $user;
    }

    public function updateProfile(User $user, array $data): User
    {
        return $this->users->update($user, $data);
    }
}
