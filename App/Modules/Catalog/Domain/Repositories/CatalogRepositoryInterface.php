<?php

namespace App\Modules\Catalog\Domain\Repositories;

use App\Shared\Contracts\BaseRepositoryInterface;

interface CatalogRepositoryInterface
    extends BaseRepositoryInterface
{
    public function count(
        $category = null,
        $search = null
    );

    public function getAll(
        $limit = null,
        $offset = 0
    );

    public function getCategoryCatalog(
        $category,
        $limit = null,
        $offset = 0
    );

    public function getSearchCatalog(
        $search,
        $category = null,
        $limit = null,
        $offset = 0
    );

    public function getRandomCatalog();
}