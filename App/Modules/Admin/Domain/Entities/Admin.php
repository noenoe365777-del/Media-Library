<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

class Admin
{
    public function __construct(
        private int $id,
        private string $username,
        private string $email,
        private string $password
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function verifyPassword(
        string $password
    ): bool {

        return password_verify(
            $password,
            $this->password
        );
    }
}