<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Commands\Login;

use Exception;

use App\Modules\Admin\Domain\Repositories\AdminRepositoryInterface;

class LoginHandler
{
    public function __construct(
        private AdminRepositoryInterface $repository
    ) {}

    public function handle(
        LoginCommand $command
    ): array {

        $admin = $this->repository->findByEmail(
            $command->email
        );

        if (!$admin) {

            throw new Exception(
                'Admin not found'
            );
        }

       echo '<pre>';

if (
    !$admin->verifyPassword(
        $command->password
    )
) {
    throw new Exception(
        'Wrong password'
    );
}
        return [
            'id' => $admin->getId(),

            'username' => $admin->getUsername(),

            'email' => $admin->getEmail()
        ];
    }
}