<?php

namespace App\Modules\Catalog\Application\Queries\GetCatalogById;

class GetCatalogByIdQuery
{
    public function __construct(
        public readonly int $id
    ) {
    }
}