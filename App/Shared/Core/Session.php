<?php

declare(strict_types=1);

namespace App\Shared\Core;

class Session
{
    /**
     * GET SESSION VALUE
     */
    public static function get(
        string $key,
        mixed $default = null
    ): mixed {

        return $_SESSION[$key]
            ?? $default;
    }

    /**
     * SET SESSION VALUE
     */
    public static function set(
        string $key,
        mixed $value
    ): void {

        $_SESSION[$key] = $value;
    }

    /**
     * HAS SESSION KEY
     */
    public static function has(
        string $key
    ): bool {

        return isset($_SESSION[$key]);
    }

    /**
     * REMOVE SESSION KEY
     */
    public static function remove(
        string $key
    ): void {

        unset($_SESSION[$key]);
    }

    /**
     * FLASH VALUE
     */
    public static function flash(
        string $key,
        mixed $default = null
    ): mixed {

        $value =
            $_SESSION[$key]
            ?? $default;

        unset($_SESSION[$key]);

        return $value;
    }
    

    /**
     * OLD INPUT
     */
    public static function old(
        string $key,
        mixed $default = ''
    ): mixed {

        return $_SESSION['old'][$key]
            ?? $default;
    }

    /**
     * VALIDATION ERROR
     */
    public static function error(
        string $key
    ): ?string {

        return $_SESSION['errors'][$key][0]
            ?? null;
    }

    /**
     * CLEAR FORM DATA
     */
    public static function clearForm(): void
    {
        unset($_SESSION['old']);
        unset($_SESSION['errors']);
    }
    public static function destroy(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}