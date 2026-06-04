<?php

namespace App\Modules\Auth\Domain\Entities;

class User
{
    public function __construct(
        private ?int $id,
        private string $username,
        private string $email,
        private string $passwordHash
    ) {}

    public static function register(
        string $username,
        string $email,
        string $password
    ): self {

        return new self(
            null,
            $username,
            $email,
            password_hash(
                $password,
                PASSWORD_DEFAULT
            )
        );
    }


    public static function fromDatabase(
    int $id,
    string $username,
    string $email,
    string $passwordHash
): self {

    return new self(
        $id,
        $username,
        $email,
        $passwordHash
    );
}

 // ADD THIS METHOD
    public function toArray(): array
    {
        return [
            'username' => $this->username,
            'email' => $this->email,
            'password' => $this->passwordHash
        ];
    }


    
    public function verifyPassword(
        string $password
    ): bool {

        return password_verify(
            $password,
            $this->passwordHash
        );
    }

    public function getId(): ?int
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

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }
}