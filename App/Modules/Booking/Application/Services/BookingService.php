<?php

declare(strict_types=1);

namespace App\Modules\Booking\Application\Services;

use App\Modules\Booking\Domain\Repositories\BookingRepositoryInterface;

use App\Modules\Booking\Application\Commands\CreateBooking\CreateBookingCommand;
use App\Modules\Booking\Application\Commands\CreateBooking\CreateBookingHandler;

use App\Modules\Booking\Application\Queries\GetUserBookings\GetUserBookingsQuery;
use App\Modules\Booking\Application\Queries\GetUserBookings\GetUserBookingsHandler;

class BookingService
{
    public function __construct(
        private BookingRepositoryInterface $repository
    ) {}

    /**
     * CREATE BOOKING
     */
    public function createBooking(
        int $userId,
        int $mediaId
    ): bool {

        $command = new CreateBookingCommand(
            $userId,
            $mediaId
        );

        $handler = new CreateBookingHandler(
            $this->repository
        );

        return $handler->handle(
            $command
        );
    }

    /**
     * GET USER BOOKINGS
     */
    public function getUserBookings(
        int $userId
    ): array {

        $query = new GetUserBookingsQuery(
            $userId
        );

        $handler = new GetUserBookingsHandler(
            $this->repository
        );

        return $handler->handle(
            $query
        );
    }

    /**
     * GET BOOKING BY ID
     */
    public function getBookingById(
        int $id
    ): ?array {

        return $this->repository
            ->findById($id);
    }

    /**
     * CANCEL BOOKING
     */
    public function cancelBooking(
        int $id
    ): bool {

        return $this->repository
            ->cancel($id);
    }
}