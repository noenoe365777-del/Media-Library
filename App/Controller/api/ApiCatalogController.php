<?php
namespace App\Controller\api;
use App\Service\CatalogService;
// require_once BASE_PATH . '/App/Service/CatalogService.php';

/*
 * API Controller (JSON only)
 */
class ApiCatalogController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    /*
     * GET /api/catalog/home
     */
    public function home(): array
    {
        header('Content-Type: application/json');

        $data = $this->catalogService->getHomePageData();

        echo json_encode([
            'status' => true,
            'data' => $data,
        ]);

        return [];
    }

    /*
     * GET /api/catalog
     */
    public function index(): array
    {
        header('Content-Type: application/json');

        $data = $this->catalogService->getCatalogPage($_GET);

        echo json_encode([
            'status' => true,
            'data' => $data,
        ]);

        return [];
    }
}
