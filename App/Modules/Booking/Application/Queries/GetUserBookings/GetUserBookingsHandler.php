<?php

declare(strict_types=1);

namespace App\Modules\Booking\Application\Queries\GetUserBookings;

use App\Modules\Booking\Domain\Repositories\BookingRepositoryInterface;

class GetUserBookingsHandler
{
    public function __construct(
        private BookingRepositoryInterface $repository
    ) {}

    public function handle(
        GetUserBookingsQuery $query
    ): array {

        return $this->repository
            ->findByUserId(
                $query->userId
            );
    }
}