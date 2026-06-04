<?php

namespace App\Modules\Reservation\Application\Services;

class ReservationService
{
    public function __construct(
        private $repository
    ) {}

    public function reserve(
        int $userId,
        int $mediaId
    ): bool {

        return $this->repository->create(
            $userId,
            $mediaId
        );
    }

    public function myReservations(
        int $userId
    ): array {

        return $this->repository->getByUser(
            $userId
        );
    }

    public function all(): array
    {
        return $this->repository->getAll();
    }

    public function approve(
        int $id,
        int $adminId
    ): bool {

        return $this->repository
            ->approve(
                $id,
                $adminId
            );
    }

    public function reject(
        int $id,
        int $adminId
    ): bool {

        return $this->repository
            ->reject(
                $id,
                $adminId
            );
    }

    public function cancel(
        int $reservationId
    ): bool {

        return $this->repository
            ->cancel(
                $reservationId
            );
    }

   public function getUserReservations(
    int $userId
): array
{
    return $this->repository
        ->getUserReservations(
            $userId
        );
}

public function notifications(
    int $userId
): array {

    return $this->repository
        ->getNotifications($userId);
}

}