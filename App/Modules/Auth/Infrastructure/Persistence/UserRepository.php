<?php

namespace App\Modules\Auth\Infrastructure\Persistence;

use PDO;
use PDOException;
use App\Shared\Core\BaseRepository;
use App\Modules\Auth\Domain\Entities\User;
use App\Modules\Auth\Domain\Repositories\UserRepositoryInterface;
use App\Shared\Exceptions\DatabaseException;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    /**
     * STORED PROCEDURES
     */
    protected string $createProcedure =
        'sp_create_user';

    protected string $findProcedure =
        'sp_get_user_by_id';

    protected string $deleteProcedure =
        'sp_delete_user';

    public function __construct(
        PDO $db
    ) {

        parent::__construct($db);
    }

    /**
     * FIND USER BY EMAIL
     */
    public function findByEmail(
    string $email
): ?User {

    try {

        $stmt = $this->db->prepare(
            "CALL sp_find_user_by_email(:email)"
        );

        $stmt->execute([
            ':email' => $email
        ]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt->closeCursor();

        if (!$data) {
            return null;
        }

        return User::fromDatabase(
            (int) $data['id'],
            $data['username'],
            $data['email'],
            $data['password']
        );

    } catch (PDOException $e) {

        throw new DatabaseException(
            'findByEmail failed: ' .
            $e->getMessage()
        );
    }
}
    /* EMAIL EXISTS
     */
    public function exists(
        string $email
    ): bool {

        $stmt =
            $this->db->prepare(

                "CALL sp_user_email_exists(
                    :email
                )"

            );

        $stmt->execute([

            ':email' => $email

        ]);

        $result =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );

        $stmt->closeCursor();

        return (bool)
            $result['email_exists'];
    }

    /**
     * USERNAME EXISTS
     */
    public function usernameExists(
        string $username
    ): bool {

        $stmt =
            $this->db->prepare(

                "CALL sp_user_username_exists(
                    :username
                )"

            );

        $stmt->execute([

            ':username' => $username

        ]);

        $result =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );

        $stmt->closeCursor();

        return (bool)
            $result['username_exists'];
    }
}