<?php

namespace App\Modules\Auth\Application\Services;

use App\Modules\Auth\Application\Commands\Login\LoginCommand;
use App\Modules\Auth\Application\Commands\Login\LoginHandler;

use App\Modules\Auth\Application\Commands\Register\RegisterCommand;
use App\Modules\Auth\Application\Commands\Register\RegisterHandler;

use App\Modules\Auth\Domain\Repositories\UserRepositoryInterface;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $repository
    ) {}

    public function register(
        object $dto
    ): array {

        $command = new RegisterCommand(
            $dto->username,
            $dto->email,
            $dto->password
        );

        $handler = new RegisterHandler(
            $this->repository
        );

        return $handler->handle(
            $command
        );
    }

    public function login(
        object $dto
    ): array {

        $command = new LoginCommand(
            $dto->email,
            $dto->password
        );

        $handler = new LoginHandler(
            $this->repository
        );

        return $handler->handle(
            $command
        );
    }
}