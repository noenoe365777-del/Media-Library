<?php

declare(strict_types=1);

namespace App\Modules\Booking\Presentation\Controllers;

use App\Modules\Booking\Application\Services\BookingService;

class BookingController
{
    public function __construct(
        private BookingService $service
    ) {}

    /**
     * CREATE BOOKING
     */
    public function create(): void
    {
        if (!isset($_SESSION['user'])) {

            header(
                'Location: index.php?page=login'
            );

            exit;
        }

        $mediaId =
            (int)($_GET['media_id'] ?? 0);

        $userId =
            (int)$_SESSION['user']['id'];

        if ($mediaId <= 0) {

            header(
                'Location: index.php?page=home'
            );

            exit;
        }

        $this->service->createBooking(
            $userId,
            $mediaId
        );

        header(
            'Location: index.php?page=my-bookings'
        );

        exit;
    }

    /**
     * MY BOOKINGS
     */
    public function myBookings(): void
    {
        if (!isset($_SESSION['user'])) {

            header(
                'Location: index.php?page=login'
            );

            exit;
        }

        $userId =
            (int)$_SESSION['user']['id'];

        $bookings =
            $this->service
                ->getUserBookings(
                    $userId
                );

        require BASE_PATH .
            '/App/Modules/Booking/Presentation/Views/my-bookings.php';
    }
}