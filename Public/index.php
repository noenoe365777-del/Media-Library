<?php



session_start();


use Dotenv\Dotenv;

use App\Modules\Catalog\Presentation\Controllers\CatalogController;
use App\Modules\Catalog\Presentation\Controllers\DetailsController;
use App\Modules\suggest\Presentation\Controllers\SuggestController;
use App\Modules\Auth\Presentation\Controllers\AuthController;

use App\Controller\Api\ApiCatalogController;
use App\Controller\Api\ApiDetailsController;
use App\Controller\Api\ApiSuggestController;

use App\Modules\Catalog\Application\Services\CatalogService;
use App\Modules\suggest\Application\Services\FormatService;
use App\Modules\Auth\Application\Services\UserService;

use App\Modules\Auth\Infrastructure\Persistence\UserRepository;
use App\Shared\Core\BaseRepository;
use App\Modules\Auth\Presentation\Requests\LoginRequest;
use App\Modules\Auth\Presentation\Requests\RegisterRequest;
use App\Shared\Core\ErrorHandler;
use App\Shared\Core\Database;

use App\Modules\Booking\Application\Services\BookingService;
use App\Modules\Booking\Infrastructure\Persistence\BookingRepository;
use App\Modules\Booking\Presentation\Controllers\BookingController;

use App\Modules\Admin\Application\Services\AdminService;
use App\Modules\Admin\Infrastructure\Persistence\AdminRepository;
use App\Modules\Admin\Presentation\Controllers\AdminController;

use App\Shared\Exceptions\NotFoundException;

use App\Modules\Reservation\Application\Services\ReservationService;
use App\Modules\Reservation\Infrastructure\Persistence\ReservationRepository;
use App\Modules\Reservation\Presentation\Controllers\InvoiceController;
use App\Modules\Reservation\Presentation\Controllers\ReservationController;

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/App/Shared/Core/Database.php';
require_once BASE_PATH . '/App/Shared/Core/CustomPath.php';
// require_once BASE_PATH . '/Controller/api/ApiDetailsController.php';
// require_once BASE_PATH . '/Controller/api/ApiCatalogController.php';
// require_once BASE_PATH . '/Controller/api/ApiSuggestController.php';





$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();


ErrorHandler::register();


/**
 * DATABASE
 */
$db = new PDO(
    "mysql:host=localhost;dbname=database01;charset=utf8mb4",
    "root",
    "",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
/*

try {

    require_once BASE_PATH .
        '/App/Modules/Booking/Infrastructure/Persistence/BookingRepository.php';

    echo "File loaded successfully";

} catch (\Throwable $e) {

    echo "<pre>";
    echo "MESSAGE: " . $e->getMessage();
    echo "\n\nFILE: " . $e->getFile();
    echo "\n\nLINE: " . $e->getLine();
    echo "</pre>";
}

exit;*/



/* =========================
   INIT SERVICES
========================= */
$catalogService = new CatalogService();
$formatService  = new FormatService();
$userRepository = new \App\Modules\Auth\Infrastructure\Persistence\UserRepository($db);
$userService = new \App\Modules\Auth\Application\Services\UserService($userRepository);
$bookingRepository = new \App\Modules\Booking\Infrastructure\Persistence\BookingRepository($db);
$bookingService = new \App\Modules\Booking\Application\Services\BookingService($bookingRepository);
$adminRepository = new \App\Modules\Admin\Infrastructure\Persistence\AdminRepository($db);
$adminService = new \App\Modules\Admin\Application\Services\AdminService($adminRepository);
$reservationRepository = new \App\Modules\Reservation\Infrastructure\Persistence\ReservationRepository($db);
$reservationService = new \App\Modules\Reservation\Application\Services\ReservationService($reservationRepository);

/*=========================
   GET ROUTE
========================= */
$page = $_GET['page'] ?? 'home';

/* =========================
   ROUTE MAP (CLEAN & DYNAMIC)
========================= */

$routes = [

    // MVC routes
    'home' => [CatalogController::class, 'home', $catalogService],
    'catalog' => [CatalogController::class, 'index', $catalogService],
    'details' => [DetailsController::class, 'show', $catalogService],
    'suggest' => [SuggestController::class, 'index', $formatService],

    // API routes
    'api/catalog' => [ApiCatalogController::class, 'index', $catalogService],
    'api/home' => [ApiCatalogController::class, 'home', $catalogService],
    'api/details' => [ApiDetailsController::class, 'show', $catalogService],
    'api/suggest' => [ApiSuggestController::class, 'store', $formatService],


    // Auth routes
    'login' => [AuthController::class, 'login', $userService],
    'register' => [AuthController::class, 'register', $userService],

   'logout' => [AuthController::class,'logout', $userService],

   'booking' => [
    BookingController::class,
    'create',
    $bookingService
],

'my-bookings' => [
    BookingController::class,
    'myBookings',
    $bookingService
],

'admin-login' => [
    AdminController::class,
    'login',
    $adminService
],

'admin-dashboard' => [
    AdminController::class,
    'dashboard',
    $adminService
],

'admin-add' => [
    AdminController::class,
    'add',
    $adminService
],

'admin-logout' => [
    AdminController::class,
    'logout',
    $adminService
],

'reservation-create' => [
    ReservationController::class,
    'create',
    $reservationService
],

'reservation-approve' => [
    ReservationController::class,
    'approve',
    $reservationService
],

'reservation-reject' => [
    ReservationController::class,
    'reject',
    $reservationService
],

'reservation-cancel' => [
    ReservationController::class,
    'cancel',
    $reservationService
],

'admin-reservations' => [
    ReservationController::class,
    'adminReservations',
    $reservationService
],

'my-reservations' => [
    ReservationController::class,
    'myReservations',
    $reservationService
],

'my-invoices' => [
    InvoiceController::class,
    'myInvoices',
    $reservationService
],

'invoice' => [
    InvoiceController::class,
    'viewInvoice',
    $reservationService
],

'download-invoice' => [
    InvoiceController::class,
    'downloadInvoice',
    $reservationService
],

'admin-invoices' => [
    InvoiceController::class,
    'adminInvoices',
    $reservationService
]
];

/* =========================
   EXECUTE ROUTE
========================= */

if (isset($routes[$page])) {

    [
        $controllerClass,
        $method,
        $service
    ] = $routes[$page];

    /**
     * CONTROLLER
     */
    $controller =
        new $controllerClass(
            $service
        );

    /**
     * LOGIN REQUEST
     */
    if ($page === 'login') {

        $request =
            new LoginRequest();

        $controller->$method(
            $request
        );

    /**
     * REGISTER REQUEST
     */
    } elseif ($page === 'register') {

        $request =
            new RegisterRequest();

        $controller->$method(
            $request
        );

    /**
     * NORMAL ROUTES
     */
    } else {

        $controller->$method();
    }

    exit;
}

/* =========================
   404 FALLBACK
========================= */


throw new \App\Shared\Exceptions\NotFoundException(
    'Route not found'
);