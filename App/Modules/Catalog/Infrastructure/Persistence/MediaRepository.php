<?php

namespace App\Modules\Catalog\Infrastructure\Persistence;

use PDO;
use PDOException;
use App\Shared\Core\BaseRepository;
use App\Model\Media;

class MediaRepository extends BaseRepository
{
    public function __construct(
        private PDO $db
    ) {}

    /**
     * FIND MEDIA DETAILS
     */
    public function find(
        int $id
    ): ?Media {

        try {

            $stmt = $this->db->prepare(

                "CALL sp_media_details(:id)"

            );

            $stmt->execute([

                ':id' => $id

            ]);

            $data = $stmt->fetch(
                PDO::FETCH_ASSOC
            );

            $stmt->closeCursor();

            if (!$data) {

                return null;
            }

            return Media::fromArray(
                $data
            );

        } catch (PDOException $e) {

            return null;
        }
    }
}