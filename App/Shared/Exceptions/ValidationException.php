<?php

declare(strict_types=1);

namespace App\Shared\Exceptions;

class ValidationException extends BaseException
{
    public function __construct(
        array $errors = [],
        string $message = 'Validation failed'
    ) {
        parent::__construct(
            $message,
            422,
            $errors
        );
    }

    public static function emailExists(): self
    {
        return new self(
            [
                'email' => [
                    'Email already exists'
                ]
            ]
        );
    }

    public static function usernameExists(): self
    {
        return new self(
            [
                'username' => [
                    'Username already exists'
                ]
            ]
        );
    }
}