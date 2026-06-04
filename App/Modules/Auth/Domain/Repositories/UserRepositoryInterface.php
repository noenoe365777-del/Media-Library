<?php

namespace App\Modules\Auth\Domain\Repositories;

use App\Modules\Auth\Domain\Entities\User;

interface UserRepositoryInterface
{
    public function create(
        User $user
    ): bool;

    public function findByEmail(
        string $email
    ): ?User;

    public function exists(
        string $email
    ): bool;

    public function usernameExists(
        string $username
    ): bool;
}