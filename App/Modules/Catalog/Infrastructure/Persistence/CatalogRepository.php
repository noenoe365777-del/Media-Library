<?php

namespace App\Modules\Catalog\Infrastructure\Persistence;

use PDO;
use App\Shared\Core\BaseRepository;

use App\Modules\Catalog\Domain\Repositories\CatalogRepositoryInterface;

class CatalogRepository extends BaseRepository implements CatalogRepositoryInterface
{
    protected string $table = 'view_catalog';

    protected string $primaryKey = 'media_id';

    public function __construct(PDO $db)
    {
        parent::__construct($db);
    }

    /**
     * Count catalog items
     */
    public function count(
        $category = null,
        $search = null
    ) {

        $search =
            !empty($search)
                ? $search
                : null;

        $category =
            !empty($category)
                ? $category
                : null;

        $result = $this->db->prepare(

            "CALL sp_search_catalog_count(
                :search,
                :category
            )"

        );

        $result->bindValue(

            ':search',

            $search,

            $search === null
                ? PDO::PARAM_NULL
                : PDO::PARAM_STR

        );

        $result->bindValue(

            ':category',

            $category,

            $category === null
                ? PDO::PARAM_NULL
                : PDO::PARAM_STR

        );

        $result->execute();

        $count = $result->fetchColumn();

        $result->nextRowset();
        $result->closeCursor();

        return $count;
    }

    /**
     * Get full catalog
     */
    public function getAll(
        $limit = null,
        $offset = 0
    ) {

        $result = $this->db->prepare(

            "CALL sp_get_full_catalog(
                ?,
                ?
            )"

        );

        $result->bindParam(

            1,

            $limit,

            $limit === null
                ? PDO::PARAM_NULL
                : PDO::PARAM_INT

        );

        $result->bindParam(
            2,
            $offset,
            PDO::PARAM_INT
        );

        $result->execute();

        $catalog = $result->fetchAll(
            PDO::FETCH_ASSOC
        );

        $result->closeCursor();

        return $catalog;
    }

    /**
     * Get catalog by category
     */
    public function getCategoryCatalog(
        $category,
        $limit = null,
        $offset = 0
    ) {

        $result = $this->db->prepare(

            "CALL sp_get_catalog(
                ?,
                ?,
                ?
            )"

        );

        $result->bindParam(
            1,
            $category,
            PDO::PARAM_STR
        );

        $result->bindParam(

            2,

            $limit,

            $limit === null
                ? PDO::PARAM_NULL
                : PDO::PARAM_INT

        );

        $result->bindParam(
            3,
            $offset,
            PDO::PARAM_INT
        );

        $result->execute();

        $catalog = $result->fetchAll(
            PDO::FETCH_ASSOC
        );

        $result->closeCursor();

        return $catalog;
    }

    /**
     * Search catalog
     */
    public function getSearchCatalog(
        $search,
        $category = null,
        $limit = null,
        $offset = 0
    ) {

        $search =
            $search === ''
                ? null
                : $search;

        $category =
            $category === ''
                ? null
                : $category;

        $result = $this->db->prepare(

            "CALL sp_search_catalog(
                ?,
                ?,
                ?,
                ?
            )"

        );

        $result->bindValue(

            1,

            $search,

            $search === null
                ? PDO::PARAM_NULL
                : PDO::PARAM_STR

        );

        $result->bindValue(

            2,

            $category,

            $category === null
                ? PDO::PARAM_NULL
                : PDO::PARAM_STR

        );

        $result->bindValue(
            3,
            $limit,
            PDO::PARAM_INT
        );

        $result->bindValue(
            4,
            $offset,
            PDO::PARAM_INT
        );

        $result->execute();

        $catalog = $result->fetchAll(
            PDO::FETCH_ASSOC
        );

        $result->nextRowset();
        $result->closeCursor();

        return $catalog;
    }

    /**
     * Get random catalog items
     */
    public function getRandomCatalog(): array
    {
        $stmt = $this->db->query(

            "SELECT
                media_id,
                title,
                category,
                img
             FROM view_random"

        );

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }


/**
     * GET SINGLE ITEM DETAILS
     */
    public function getById(
        int $id
    ): array {

        $stmt = $this->db->prepare(

            "CALL sp_get_media_details(:id)"

        );

        $stmt->bindValue(

            ':id',

            $id,

            PDO::PARAM_INT

        );

        $stmt->execute();

        $item = $stmt->fetch(
            PDO::FETCH_ASSOC
        );

        $stmt->nextRowset();

        $stmt->closeCursor();

        /**
         * ITEM NOT FOUND
         */
        if (!$item) {

            return [];
        }

        /**
         * CONVERT STRINGS TO ARRAYS
         */

        $item['author'] =

            !empty($item['author'])

            ? explode(
                ', ',
                $item['author']
            )

            : [];

        $item['director'] =

            !empty($item['director'])

            ? explode(
                ', ',
                $item['director']
            )

            : [];

        $item['star'] =

            !empty($item['star'])

            ? explode(
                ', ',
                $item['star']
            )

            : [];

        $item['artist'] =

            !empty($item['artist'])

            ? explode(
                ', ',
                $item['artist']
            )

            : [];

        return $item;
    }
}


