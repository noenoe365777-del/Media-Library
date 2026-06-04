<?php

declare(strict_types=1);

namespace App\Modules\Auth\Application\Commands\Login;

use App\Modules\Auth\Domain\Repositories\UserRepositoryInterface;
use App\Shared\Exceptions\AuthenticationException;

class LoginHandler
{
    public function __construct(
        private UserRepositoryInterface $repository
    ) {}

    public function handle(
    LoginCommand $command
): array {

    $user = $this->repository->findByEmail(
        $command->email
    );

    if (!$user) {
        throw AuthenticationException::emailNotFound();
    }

    if (!$user->verifyPassword(
        $command->password
    )) {
        throw AuthenticationException::wrongPassword();
    }

    return [
        'id' => $user->getId(),
        'username' => $user->getUsername(),
        'email' => $user->getEmail()
    ];
}
}