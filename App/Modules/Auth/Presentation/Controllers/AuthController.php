<?php

declare(strict_types=1);

namespace App\Modules\Auth\Presentation\Controllers;

use App\Shared\Core\BaseController;
use App\Shared\Core\Session;

use App\Modules\Auth\Application\Services\UserService;

use App\Modules\Auth\Presentation\Requests\RegisterRequest;
use App\Modules\Auth\Presentation\Requests\LoginRequest;

use App\Shared\Exceptions\ValidationException;
use App\Shared\Exceptions\AuthenticationException;

class AuthController extends BaseController
{
    public function __construct(
        private UserService $userService
    ) {}

    /**
     * REGISTER
     */
    public function register(
        RegisterRequest $request
    ): void {

        $errors = [];

        if (
            $_SERVER['REQUEST_METHOD'] === 'POST'
        ) {

            $errors = $this->validate(
                $request,
                $_POST
            );

            if (empty($errors)) {

                $dto = $request->toDTO($_POST);

                try {

                    $this->userService->register(
                        $dto
                    );

                    Session::flash(
                        'success',
                        'Registration successful'
                    );

                    $this->redirect(
                        'index.php?page=login'
                    );

                } catch (ValidationException $e) {

                    $errors = $e->getErrors();

                } catch (\Exception $e) {

                    $errors = [
                        'general' => [
                            $e->getMessage()
                        ]
                    ];
                }
            }
        }

        $this->view(
            'auth/register',
            compact('errors')
        );
    }

    /**
     * LOGIN
     */
    public function login(
        LoginRequest $request
    ): void {

        $errors = [];

        if (
            $_SERVER['REQUEST_METHOD'] === 'POST'
        ) {

            $errors = $this->validate(
                $request,
                $_POST
            );

            if (empty($errors)) {

                $dto = $request->toDTO($_POST);

                try {

                    $user = $this->userService
                        ->login($dto);

                    Session::set(
                        'user',
                        $user
                    );

                    Session::flash(
                        'success',
                        'Login successful'
                    );

                    $this->redirect(
                        'index.php?page=home'
                    );

                } catch (AuthenticationException $e) {

                    $errors = $e->errors();

                } catch (\Exception $e) {

                    $errors = [
                        'general' => [
                            $e->getMessage()
                        ]
                    ];
                }
            }
        }

        $this->view(
            'auth/login',
            compact('errors')
        );
    }

    /**
     * LOGOUT
     */
    public function logout(): void
    {
        Session::destroy();

        $this->redirect(
            'index.php?page=login'
        );
    }
}