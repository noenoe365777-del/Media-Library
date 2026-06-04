<?php

declare(strict_types=1);

namespace App\Modules\Booking\Domain\Repositories;

use App\Modules\Booking\Domain\Entities\Booking;

interface BookingRepositoryInterface
{
    public function create(
        Booking $booking
    ): bool;

    public function findByUserId(
        int $userId
    ): array;

    public function findById(
        int $id
    ): ?array;

    public function cancel(
        int $id
    ): bool;
}