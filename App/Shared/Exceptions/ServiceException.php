<?php

declare(strict_types=1);

namespace App\Shared\Exceptions;

class ServiceException extends BaseException
{
    public function __construct(
        string $message = 'Service error'
    ) {
        parent::__construct(
            $message,
            500
        );
    }
}