<?php

namespace App\Modules\Reservation\Presentation\Controllers;

class ReservationController
{
    public function __construct(
        private $service
    ) {}

    public function create(): void
    {
        if (empty($_SESSION['user']['id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $mediaId = (int)($_GET['media_id'] ?? 0);

        if ($mediaId <= 0) {
            header('Location: index.php?page=catalog');
            exit;
        }

        $this->service->reserve(
            $_SESSION['user']['id'],
            $mediaId
        );

        header('Location: index.php?page=my-reservations');
        exit;
    }

    public function myReservations(): void
{
    if (!isset($_SESSION['user'])) {
        header('Location:index.php?page=login');
        exit;
    }

    $userId =
        $_SESSION['user']['id'];

    $reservations =
        $this->service
             ->getUserReservations($userId);

            
             $userId = $_SESSION['user']['id'];

$notifications =
    $this->service
         ->notifications($userId);


    require BASE_PATH .
        '/App/Modules/Reservation/Presentation/Views/my-reservations.php';
}

    public function cancel(): void
    {
        if (empty($_SESSION['user']['id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $reservationId = (int)($_GET['id'] ?? 0);

        if ($reservationId > 0) {
            $this->service->cancel($reservationId);
        }

        header('Location: index.php?page=my-reservations');
        exit;
    }

    public function adminReservations(): void
    {
        if (empty($_SESSION['admin']['id'])) {
            header('Location: index.php?page=admin-login');
            exit;
        }

        $reservations = $this->service->all();

        require BASE_PATH .
        '/App/Modules/Reservation/Presentation/Views/admin-reservations.php';
    }

    public function approve(): void
    {
        if (empty($_SESSION['admin']['id'])) {
            header('Location: index.php?page=admin-login');
            exit;
        }

        $reservationId = (int)($_GET['id'] ?? 0);

        if ($reservationId > 0) {
            $this->service->approve($reservationId, $_SESSION['admin']['id']);
        }

        header('Location: index.php?page=admin-dashboard');
        exit;
    }

    public function reject(): void
    {
        if (empty($_SESSION['admin']['id'])) {
            header('Location: index.php?page=admin-login');
            exit;
        }

        $reservationId = (int)($_GET['id'] ?? 0);

        if ($reservationId > 0) {
            $this->service->reject($reservationId, $_SESSION['admin']['id']);
        }

        header('Location: index.php?page=admin-dashboard');
        exit;
    }
}