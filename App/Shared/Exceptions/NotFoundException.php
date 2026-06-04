<?php

declare(strict_types=1);

namespace App\Shared\Exceptions;

class NotFoundException extends BaseException
{
    public function __construct(
        string $message = 'Resource not found'
    ) {
        parent::__construct(
            $message,
            404
        );
    }

    public static function user(): self
    {
        return new self(
            'User not found'
        );
    }

    public static function media(): self
    {
        return new self(
            'Media item not found'
        );
    }

    public static function page(): self
    {
        return new self(
            'Page not found'
        );
    }
}