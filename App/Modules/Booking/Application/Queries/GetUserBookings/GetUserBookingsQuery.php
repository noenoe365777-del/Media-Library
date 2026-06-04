<?php

declare(strict_types=1);

namespace App\Modules\Booking\Application\Queries\GetUserBookings;

class GetUserBookingsQuery
{
    public function __construct(
        public readonly int $userId
    ) {}
}