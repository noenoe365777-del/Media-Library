<?php

namespace App\Modules\Catalog\Presentation\Controllers;

use App\Modules\Catalog\Application\Services\CatalogService;

class CatalogController
{
    private CatalogService $catalogService;

    public function __construct(
        CatalogService $catalogService
    ) {
        $this->catalogService = $catalogService;
    }

    public function home(): void
    {
        $data = $this->catalogService->getHomePageData();

        extract($data);

        require BASE_PATH .
            '/App/Modules/Catalog/Presentation/Views/home.php';
    }

    public function index(): void
    {
        $data =
            $this->catalogService
                ->getCatalogPage($_GET);

        extract($data);

        require BASE_PATH .
            '/App/Modules/Catalog/Presentation/Views/catalog.php';
    }
}