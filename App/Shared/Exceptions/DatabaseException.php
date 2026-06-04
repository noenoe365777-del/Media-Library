<?php

declare(strict_types=1);

namespace App\Shared\Exceptions;

class DatabaseException extends BaseException
{
    public function __construct(
        string $message = 'Database error'
    ) {
        parent::__construct(
            $message,
            500
        );
    }

    public static function connectionFailed(
        string $message = ''
    ): self {
        return new self(
            'Database connection failed. ' . $message
        );
    }

    public static function queryFailed(
        string $message = ''
    ): self {
        return new self(
            'Database query failed. ' . $message
        );
    }
}