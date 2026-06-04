<?php

declare(strict_types=1);

namespace App\Shared\Exceptions;

abstract class BaseException extends \Exception
{
    protected array $errors = [];

    public function __construct(
        string $message = '',
        int $code = 500,
        array $errors = []
    ) {
        parent::__construct(
            $message,
            $code
        );

        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}