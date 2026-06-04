<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Controllers;

use App\Modules\Admin\Application\Services\AdminService;

class AdminController
{
    public function __construct(
        private AdminService $service
    ) {}

    /**
     * ADMIN LOGIN
     */
public function login(): void
{
    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        try {

            $admin = $this->service->login(
                $_POST['email'],
                $_POST['password']
            );

            $_SESSION['admin'] = $admin;

            header(
                'Location: index.php?page=admin-dashboard'
            );

            exit;

        } catch (\Exception $e) {

            $errors['general'][] =
                $e->getMessage();
        }
    }

    require BASE_PATH .
        '/App/Modules/Admin/Presentation/Views/login.php';
}
    /**
     * ADMIN DASHBOARD
     */
   public function dashboard(): void
{
    if (!isset($_SESSION['admin'])) {

        header(
            'Location: index.php?page=admin-login'
        );

        exit;
    }

    $stats =
        $this->service->dashboard();


        $recentReservations =
    $this->service
        ->recentReservations();

        $recentPaidReservations =
    $this->service
        ->recentPaidReservations();

        $recentActivity =
    $this->service
        ->recentActivity();

        

    require
        BASE_PATH .
        '/App/Modules/Admin/Presentation/Views/dashboard.php';
}

    public function add(): void
    {
        if (!isset($_SESSION['admin'])) {
            header(
                'Location: index.php?page=admin-login'
            );
            exit;
        }

        require
            BASE_PATH .
            '/App/Modules/Admin/Presentation/Views/add.php';
    }

    /**
     * ADMIN LOGOUT
     */
    public function logout(): void
    {
        unset(
            $_SESSION['admin']
        );

        header(
            'Location: index.php?page=admin-login'
        );

        exit;
    }
}