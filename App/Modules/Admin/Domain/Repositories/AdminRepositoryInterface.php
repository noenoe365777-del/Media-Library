<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Repositories;

use App\Modules\Admin\Domain\Entities\Admin;

interface AdminRepositoryInterface
{
    public function findByEmail(
        string $email
    ): ?Admin;

    public function getTotalUsers(): int;

    public function getTotalMedia(): int;

    public function getTotalBookings(): int;

    public function getTotalPaidReservations(): int;

    public function getTotalBooks(): int;

    public function getTotalMovies(): int;

    public function getTotalMusic(): int;

    public function getRecentReservations(): array;

    public function getRecentPaidReservations(): array;

    public function getRecentActivity(): array;
}