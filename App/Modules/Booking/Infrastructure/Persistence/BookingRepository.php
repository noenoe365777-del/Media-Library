<?php

declare(strict_types=1);

namespace App\Modules\Booking\Infrastructure\Persistence;

use PDO;
use PDOException;

use App\Modules\Booking\Domain\Entities\Booking;
use App\Modules\Booking\Domain\Repositories\BookingRepositoryInterface;
use App\Shared\Exceptions\DatabaseException;

class BookingRepository implements BookingRepositoryInterface
{
    public function __construct(
        private PDO $db
    ) {}

    /**
     * CREATE BOOKING
     */
    public function create(
        Booking $booking
    ): bool {

        try {

            $stmt = $this->db->prepare(
                "INSERT INTO bookings (
                    user_id,
                    media_id,
                    status
                ) VALUES (
                    :user_id,
                    :media_id,
                    :status
                )"
            );

            $result = $stmt->execute([
                ':user_id'  => $booking->getUserId(),
                ':media_id' => $booking->getMediaId(),
                ':status'   => $booking->getStatus()
            ]);

            return $result;

        } catch (PDOException $e) {

            throw new DatabaseException(
                'Create booking failed: ' .
                $e->getMessage()
            );
        }
    }

    /**
     * GET BOOKINGS BY USER
     */
    public function findByUserId(
        int $userId
    ): array {

        try {

            $stmt = $this->db->prepare(
                "SELECT
                    b.*,
                    m.title,
                    m.img,
                    mt.category
                FROM bookings b
                INNER JOIN media m ON b.media_id = m.media_id
                INNER JOIN Media_Types mt ON m.media_types_id = mt.media_types_id
                WHERE b.user_id = :user_id
                ORDER BY b.created_at DESC"
            );

            $stmt->execute([
                ':user_id' => $userId
            ]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            throw new DatabaseException(
                'Find bookings failed: ' .
                $e->getMessage()
            );
        }
    }

    /**
     * FIND BOOKING BY ID
     */
    public function findById(
        int $id
    ): ?array {

        try {

            $stmt = $this->db->prepare(
                "SELECT *
                FROM bookings
                WHERE id = :id
                LIMIT 1"
            );

            $stmt->execute([
                ':id' => $id
            ]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result ?: null;

        } catch (PDOException $e) {

            throw new DatabaseException(
                'Find booking failed: ' .
                $e->getMessage()
            );
        }
    }

    /**
     * CANCEL BOOKING
     */
    public function cancel(
        int $id
    ): bool {

        try {

            $stmt = $this->db->prepare(
                "UPDATE bookings
                SET status = 'cancelled'
                WHERE id = :id"
            );

            return $stmt->execute([
                ':id' => $id
            ]);

        } catch (PDOException $e) {

            throw new DatabaseException(
                'Cancel booking failed: ' .
                $e->getMessage()
            );
        }
    }
}