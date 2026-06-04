<?php

namespace App\Modules\Auth\Application\Commands\Register;

use App\Modules\Auth\Domain\Entities\User;
use App\Modules\Auth\Domain\Repositories\UserRepositoryInterface;

use App\Shared\Exceptions\ValidationException;
use App\Shared\Exceptions\ServiceException;

class RegisterHandler
{
    public function __construct(
        private UserRepositoryInterface $repository
    ) {}

    public function handle(
        RegisterCommand $command
    ): array {

        if (
            $this->repository->usernameExists(
                $command->username
            )
        ) {
            throw ValidationException::usernameExists();
        }

        if (
            $this->repository->exists(
                $command->email
            )
        ) {
            throw ValidationException::emailExists();
        }

        $user = User::register(
            $command->username,
            $command->email,
            $command->password
        );

        $created =
            $this->repository->create($user);

        if (!$created) {
            throw new ServiceException(
                'Registration failed'
            );
        }

        return [
            'username' => $user->getUsername(),
            'email' => $user->getEmail()
        ];
    }
}