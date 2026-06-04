<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Commands\Login;

class LoginCommand
{
    public function __construct(
        public string $email,
        public string $password
    ) {}
}