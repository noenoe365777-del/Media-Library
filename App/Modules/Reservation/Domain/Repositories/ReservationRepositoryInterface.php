<?php

namespace App\Modules\Reservation\Domain\Repositories;

interface ReservationRepositoryInterface
{
    public function create(
        int $userId,
        int $mediaId
    ): bool;

    public function getByUser(
        int $userId
    ): array;

    public function getAll(): array;

    public function approve(
        int $reservationId,
        int $adminId
    ): bool;

    public function reject(
        int $reservationId,
        int $adminId
    ): bool;
}