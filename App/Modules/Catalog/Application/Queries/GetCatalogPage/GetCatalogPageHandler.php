<?php

namespace App\Modules\Catalog\Application\Queries\GetCatalogPage;

use App\Modules\Catalog\Domain\Repositories\CatalogRepositoryInterface;

class GetCatalogPageHandler
{
    public function __construct(
        private CatalogRepositoryInterface $repo
    ) {
    }

    public function handle(GetCatalogPageQuery $query): array
    {
        $section = $query->category;
        $search = $query->search;
        $currentPage = max(1, $query->page);

        $totalItems = $this->repo->count(
            $section,
            $search
        );

        $itemsPerPage = 8;

        $totalPages = max(
            1,
            (int) ceil($totalItems / $itemsPerPage)
        );

        $offset = ($currentPage - 1) * $itemsPerPage;

        if ($search !== null && $section !== null) {

            $catalog = $this->repo->getSearchCatalog(
                $search,
                $section,
                $itemsPerPage,
                $offset
            );

        } elseif ($search !== null) {

            $catalog = $this->repo->getSearchCatalog(
                $search,
                null,
                $itemsPerPage,
                $offset
            );

        } elseif ($section !== null) {

            $catalog = $this->repo->getCategoryCatalog(
                $section,
                $itemsPerPage,
                $offset
            );

        } else {

            $catalog = $this->repo->getAll(
                $itemsPerPage,
                $offset
            );
        }

        return [
            'catalog' => $catalog,
            'section' => $section,
            'search' => $search,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'pageTitle' => $section
                ? ucfirst($section)
                : 'Full Catalog'
        ];
    }
}