<?php

declare(strict_types=1);

namespace App\Modules\Booking\Application\Commands\CreateBooking;

class CreateBookingCommand
{
    public function __construct(
        public readonly int $userId,
        public readonly int $mediaId
    ) {}
}