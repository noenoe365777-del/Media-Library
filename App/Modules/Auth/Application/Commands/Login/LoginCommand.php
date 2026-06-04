<?php

namespace App\Modules\Auth\Application\Commands\Login;

class LoginCommand
{
    public function __construct(
        public readonly string $email,
        public readonly string $password
    ) {}
}