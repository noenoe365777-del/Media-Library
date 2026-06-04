<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Queries\GetDashboardStats;

use App\Modules\Admin\Domain\Repositories\AdminRepositoryInterface;

class GetDashboardStatsHandler
{
    public function __construct(
        private AdminRepositoryInterface $repository
    ) {}

    public function handle(
        GetDashboardStatsQuery $query
    ): array {

        return [

            'users' =>
                $this->repository
                    ->getTotalUsers(),

            'media' =>
                $this->repository
                    ->getTotalMedia(),

            'bookings' =>
                $this->repository
                    ->getTotalBookings(),

            'books' =>
                $this->repository
                    ->getTotalBooks(),

            'movies' =>
                $this->repository
                    ->getTotalMovies(),

            'music' =>
                $this->repository
                    ->getTotalMusic()
        ];
    }
}