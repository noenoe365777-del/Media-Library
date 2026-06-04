<?php

namespace App\Shared\Core;

use PDO;
use PDOException;
use App\Shared\Contracts\BaseRepositoryInterface;

abstract class BaseRepository
    implements BaseRepositoryInterface
{
    protected PDO $db;

    protected string $createProcedure;

    protected string $findProcedure;

    protected string $deleteProcedure;

    public function __construct(
        PDO $db
    ) {
        $this->db = $db;
    }

    /**
     * GENERIC CREATE
     */
    public function create(
        object $model
    ): bool {

        try {

            $data =
                $model->toArray();

            $placeholders = [];

            foreach (
                array_keys($data)
                as $field
            ) {

                $placeholders[] =
                    ':' . $field;
            }

            $sql = sprintf(
                "CALL %s(%s)",
                $this->createProcedure,
                implode(', ', $placeholders)
            );

            $stmt =
                $this->db->prepare($sql);

            $result =
                $stmt->execute(
                    array_combine(
                        $placeholders,
                        array_values($data)
                    )
                );

            $stmt->closeCursor();

            return $result;

        } catch (PDOException $e) {

            throw new \Exception(
                $e->getMessage()
            );
        }
    }

    /**
     * GENERIC GET BY ID
     */
    public function getById(
        int $id
    ): ?array {

        try {

            $stmt =
                $this->db->prepare(
                    "CALL {$this->findProcedure}(:id)"
                );

            $stmt->execute([
                ':id' => $id
            ]);

            $data =
                $stmt->fetch(
                    PDO::FETCH_ASSOC
                );

            $stmt->closeCursor();

            return $data ?: null;

        } catch (PDOException $e) {

            return null;
        }
    }

    /**
     * GENERIC DELETE
     */
    public function delete(
        int $id
    ): bool {

        try {

            $stmt =
                $this->db->prepare(
                    "CALL {$this->deleteProcedure}(:id)"
                );

            $result =
                $stmt->execute([
                    ':id' => $id
                ]);

            $stmt->closeCursor();

            return $result;

        } catch (PDOException $e) {

            return false;
        }
    }
}