<?php

declare(strict_types=1);

namespace App\Shared\Exceptions;

class AuthenticationException extends BaseException
{
    public function __construct(
        string $message = 'Authentication failed',
        array $errors = []
    ) {
        parent::__construct(
            $message,
            401,
            $errors
        );
    }

    public static function emailNotFound(): self
    {
        return new self(
            'Email address not found',
            [
                'email' => [
                    'Email address not found'
                ]
            ]
        );
    }

    public static function wrongPassword(): self
    {
        return new self(
            'Wrong password',
            [
                'password' => [
                    'Wrong password'
                ]
            ]
        );
    }

    public static function invalidCredentials(): self
    {
        return new self(
            'Invalid credentials',
            [
                'login' => [
                    'Invalid email or password'
                ]
            ]
        );
    }
}