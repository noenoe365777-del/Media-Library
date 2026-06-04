<?php

namespace App\Modules\Auth\Application\DTO;

class UserDTO
{
    public function __construct(

        public ?int $id,

        public string $username,

        public string $email

    ) {}

    /**
     * SAFE RESPONSE ARRAY
     */
    public function toArray(): array
    {
        return [

            'id' => $this->id,

            'username' => $this->username,

            'email' => $this->email

        ];
    }
}