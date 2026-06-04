<?php

namespace App\Modules\Auth\Application\Commands\Register;

class RegisterCommand
{
    public function __construct(
        public readonly string $username,
        public readonly string $email,
        public readonly string $password
    ) {}
}