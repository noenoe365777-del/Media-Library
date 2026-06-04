<?php
namespace App\Modules\Catalog\Presentation\Controllers;
use App\Modules\Catalog\Application\Services\CatalogService;
use App\Modules\Catalog\Application\Queries\GetCatalogById\GetCatalogByIdQuery;

use App\Modules\Catalog\Application\Queries\GetCatalogById\GetCatalogByIdHandler;
/**
 * Handles displaying detailed information
 * for a single catalog item.
 */

class DetailsController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        // Inject catalog service dependency
        $this->catalogService = $catalogService;
    }

    // Show item details page
    public function show()
    {
        // Validate item ID from URL
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        // Redirect if ID is invalid
        if (!$id) {
            header("Location: " . BASE_URL . "/Public/index.php?page=catalog");
            exit;
        }

        // Get item data from service
        $item = $this->catalogService->getById($id);

        // Redirect if item does not exist
        if (empty($item)) {
            header("Location: " . BASE_URL . "/Public/index.php?page=catalog");
            exit;
        }

        // Page information
        $pageTitle = $item['title'];
        $section   = $item['category'];

        // Load details view
       require BASE_PATH .
    '/App/Modules/Catalog/Presentation/Views/details.php';
    }
}