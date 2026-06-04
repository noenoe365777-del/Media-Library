<?php

namespace App\Modules\Reservation\Domain\Entities;

class Reservation
{
    public function __construct(
        private int $reservationId,
        private int $userId,
        private int $mediaId,
        private string $status
    ) {}

    public function getReservationId(): int
    {
        return $this->reservationId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}