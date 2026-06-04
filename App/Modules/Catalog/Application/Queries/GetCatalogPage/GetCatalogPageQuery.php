<?php

namespace App\Modules\Catalog\Application\Queries\GetCatalogPage;

class GetCatalogPageQuery
{
    public function __construct(
        public readonly ?string $category,
        public readonly ?string $search,
        public readonly int $page
    ) {
    }
}