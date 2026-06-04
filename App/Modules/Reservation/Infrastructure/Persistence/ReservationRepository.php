<?php

namespace App\Modules\Reservation\Infrastructure\Persistence;

use PDO;

class ReservationRepository
{
    public function __construct(
        private PDO $db
    ) {}

   public function create(
    int $userId,
    int $mediaId
): bool {

    $stmt = $this->db->prepare(
        "CALL sp_create_reservation(?, ?)"
    );

    return $stmt->execute([
        $userId,
        $mediaId
    ]);
}
public function getByUser(
    int $userId
): array {

    $stmt = $this->db->prepare(
        "CALL sp_user_reservations(?)"
    );

    $stmt->execute([
        $userId
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


   public function getAll(): array
{
    $stmt = $this->db->prepare(
        "CALL sp_all_reservations()"
    );

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



    public function cancel(
    int $reservationId
): bool {

    $stmt = $this->db->prepare(
        "CALL sp_cancel_reservation(?)"
    );

    return $stmt->execute([
        $reservationId
    ]);
}


   public function approve(
    int $reservationId,
    int $adminId
): bool {

    $stmt = $this->db->prepare(
        "CALL sp_approve_reservation(?, ?)"
    );

    return $stmt->execute([
        $reservationId,
        $adminId
    ]);
}

   public function reject(
    int $reservationId,
    int $adminId
): bool {

    $stmt = $this->db->prepare(
        "CALL sp_reject_reservation(?, ?)"
    );

    return $stmt->execute([
        $reservationId,
        $adminId
    ]);
}

public function getUserReservations(
    int $userId
): array
{
    $stmt =
        $this->db->prepare(
            "CALL sp_user_reservations(?)"
        );

    $stmt->execute([
        $userId
    ]);

    return $stmt->fetchAll(
        PDO::FETCH_ASSOC
    );
}

public function getNotifications(
    int $userId
): array {

    $stmt = $this->db->prepare(
        "CALL sp_user_notifications(:user_id)"
    );

    $stmt->execute([
        ':user_id' => $userId
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}