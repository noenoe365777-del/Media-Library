<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence;

use PDO;

use App\Modules\Admin\Domain\Entities\Admin;
use App\Modules\Admin\Domain\Repositories\AdminRepositoryInterface;

class AdminRepository implements AdminRepositoryInterface
{
    public function __construct(
        private PDO $db
    ) {}

    /**
     * FIND ADMIN BY EMAIL
     */
  public function findByEmail(
    string $email
): ?Admin {

    $stmt = $this->db->prepare(
        "CALL sp_find_admin_by_email(:email)"
    );

    $stmt->execute([
        ':email' => $email
    ]);

    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
    return null;
}

return new Admin(
    (int)$data['id'],
    $data['username'],
    $data['email'],
    $data['password']
);
}
    /**
     * TOTAL USERS
     */
    public function getTotalUsers(): int
    {
        $stmt = $this->db->query(
            "CALL sp_total_users()"
        );

        $result = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

       

    
    $stmt->closeCursor();

    return (int)(
        $result['total_users'] ?? 0
    );
}

        
    

    /**
     * TOTAL MEDIA
     */
    public function getTotalMedia(): int
    {
        $stmt = $this->db->query(
            "CALL sp_total_media()"
        );

        $result = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        $stmt->closeCursor();

        return (int)(
            $result['total_media'] ?? 0
        );
    }

    /**
     * TOTAL BOOKINGS
     */
    public function getTotalBookings(): int
    {
        $stmt = $this->db->query(
            "CALL sp_total_bookings()"
        );

        $result = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        $stmt->closeCursor();

        return (int)(
            $result['total_bookings'] ?? 0
        );
    }

    /**
     * TOTAL PAID RESERVATIONS
     */
    public function getTotalPaidReservations(): int
    {
        $stmt = $this->db->query(
            "CALL sp_total_paid_reservations()"
        );

        $result = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        $stmt->closeCursor();

        return (int)(
            $result['total_paid_reservations'] ?? 0
        );
    }

    /**
     * TOTAL BOOKS
     */
    public function getTotalBooks(): int
    {
        $stmt = $this->db->query(
            "CALL sp_total_books()"
        );

        $result = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        $stmt->closeCursor();

        return (int)(
            $result['total_books'] ?? 0
        );
    }

    /**
     * TOTAL MOVIES
     */
    public function getTotalMovies(): int
    {
        $stmt = $this->db->query(
            "CALL sp_total_movies()"
        );

        $result = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        $stmt->closeCursor();

        return (int)(
            $result['total_movies'] ?? 0
        );
    }

    /**
     * TOTAL MUSIC
     */
    public function getTotalMusic(): int
    {
        $stmt = $this->db->query(
            "CALL sp_total_music()"
        );

        $result = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        $stmt->closeCursor();

        return (int)(
            $result['total_music'] ?? 0
        );
    }


public function getRecentReservations(): array
{
    $stmt = $this->db->prepare(
        "CALL sp_recent_reservations()"
    );

    $stmt->execute();

    $result =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    $stmt->closeCursor();

    return $result;
}

public function getRecentPaidReservations(): array
{
    $stmt = $this->db->prepare(
        "CALL sp_recent_paid_reservations()"
    );

    $stmt->execute();

    $result =
        $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

    $stmt->closeCursor();

    return $result;
}

public function getRecentActivity(): array
{
    $stmt = $this->db->prepare(
        "CALL sp_recent_admin_activity()"
    );

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}