<?php

namespace App\Modules\Booking\Application\Commands\CreateBooking;

use App\Modules\Booking\Domain\Entities\Booking;
use App\Modules\Booking\Domain\Repositories\BookingRepositoryInterface;

class CreateBookingHandler
{
    public function __construct(
        private BookingRepositoryInterface $repository
    ) {}

    public function handle(
        CreateBookingCommand $command
    ): bool {

        $booking = Booking::create(
            $command->userId,
            $command->mediaId
        );

        return $this->repository
            ->create($booking);
    }
}