<?php

namespace App\Modules\Catalog\Application\Queries\GetCatalogById;

use App\Modules\Catalog\Domain\Repositories\CatalogRepositoryInterface;

class GetCatalogByIdHandler
{
    public function __construct(
        private CatalogRepositoryInterface $repo
    ) {
    }

    public function handle(
        GetCatalogByIdQuery $query
    ): array {

        return $this->repo->getById(
            $query->id
        );
    }
}