<?php
namespace App\Controller\api;
use App\Service\CatalogService;
/*
 * API Controller for single catalog item
 * Returns JSON only (no views, no redirects)
 */

class ApiDetailsController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    /*
     * GET /api/catalog/item?id=1
     */
    public function show(): void
    {
        header('Content-Type: application/json');

        // Validate ID
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            echo json_encode([
                "status" => false,
                "message" => "Invalid ID"
            ]);
            exit;
        }

        // Get data from service
        $item = $this->catalogService->getById($id);

        if (empty($item)) {
            echo json_encode([
                "status" => false,
                "message" => "Item not found"
            ]);
            exit;
        }

        // Get extra page-like info (optional for API)
        $response = [
            "status" => true,
            "data" => $item,
            "meta" => [
                "pageTitle" => $item['title'],
                "section" => $item['category']
            ]
        ];

        echo json_encode($response);
        exit;
    }
}