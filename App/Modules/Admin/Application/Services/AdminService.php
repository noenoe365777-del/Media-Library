<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services;

use App\Modules\Admin\Domain\Repositories\AdminRepositoryInterface;

use App\Modules\Admin\Application\Commands\Login\LoginCommand;
use App\Modules\Admin\Application\Commands\Login\LoginHandler;

class AdminService
{
    public function __construct(
        private AdminRepositoryInterface $repository
    ) {}

    /**
     * ADMIN LOGIN
     */
    public function login(
        string $email,
        string $password
    ): array {

        $command = new LoginCommand(
            $email,
            $password
        );

        $handler = new LoginHandler(
            $this->repository
        );

        return $handler->handle(
            $command
        );
    }

    /**
     * DASHBOARD STATS
     */
    public function dashboard(): array
    {
        return [

            'users' =>
                $this->repository->getTotalUsers(),

            'media' =>
                $this->repository->getTotalMedia(),

            'bookings' =>
                $this->repository->getTotalBookings(),

            'paid' =>
                $this->repository->getTotalPaidReservations(),

            'books' =>
                $this->repository->getTotalBooks(),

            'movies' =>
                $this->repository->getTotalMovies(),

            'music' =>
                $this->repository->getTotalMusic()

        ];
    }

    public function recentReservations(): array
    {
        return $this->repository
            ->getRecentReservations();
    }

    public function recentPaidReservations(): array
    {
        return $this->repository
            ->getRecentPaidReservations();
    }

    public function recentActivity(): array
    {
        return $this->repository
            ->getRecentActivity();
    }
}