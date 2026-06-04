<?php

namespace App\Modules\Auth\Application\DTO;

class RegisterDTO
{
    public function __construct(

        public string $username,

        public string $email,

        public string $password

    ) {}
}