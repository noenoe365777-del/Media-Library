<?php

declare(strict_types=1);

namespace App\Shared\Core;

use Throwable;
use ErrorException;

use App\Exceptions\BaseException;

class ErrorHandler
{
    /**
     * REGISTER HANDLERS
     */
    public static function register(): void
    {
        set_exception_handler(
            [self::class, 'handleException']
        );

        set_error_handler(
            [self::class, 'handleError']
        );
    }

    /**
     * PHP ERRORS → EXCEPTIONS
     */
    public static function handleError(
        int $severity,
        string $message,
        string $file,
        int $line
    ): bool {

        throw new ErrorException(
            $message,
            0,
            $severity,
            $file,
            $line
        );
    }

    /**
     * HANDLE EXCEPTIONS
     */
    public static function handleException(
        Throwable $e
    ): void {

        /**
         * LOG ERROR
         */
        self::log($e);

        /**
         * CUSTOM EXCEPTIONS
         */
        if ($e instanceof BaseException) {

            self::handleBaseException($e);

            return;
        }

        /**
         * UNKNOWN EXCEPTIONS
         */
        self::handleUnknownException($e);
    }

    /**
     * HANDLE CUSTOM EXCEPTIONS
     */
    private static function handleBaseException(
        BaseException $e
    ): void {

        /**
         * HTTP STATUS CODE
         */
        http_response_code(
            $e->getStatusCode()
        );

        /**
         * API REQUEST?
         */
        $isApi = str_contains(
            $_GET['page'] ?? '',
            'api/'
        );

        /**
         * API JSON RESPONSE
         */
        if ($isApi) {

            header(
                'Content-Type: application/json'
            );

            echo json_encode([

                'success' => false,

                'message' =>
                    $e->getMessage(),

                'errors' =>
                    $e->getErrors()

            ]);

            exit;
        }

        /**
         * FORM ERRORS
         */
        if (!empty($e->getErrors())) {

            /**
             * STORE ERRORS
             */
            $_SESSION['errors'] =
                $e->getErrors();

            /**
             * STORE OLD INPUT
             */
            $_SESSION['old'] =
                $_POST;

            /**
             * REDIRECT BACK
             */
            $redirectUrl =

                $_SERVER['HTTP_REFERER']
                ?? 'index.php';

            header(
                "Location: {$redirectUrl}"
            );

            exit;
        }

        /**
         * NORMAL ERROR PAGE
         */
        echo self::renderErrorPage(

            $e->getStatusCode(),

            $e->getMessage()

        );

        exit;
    }

    /**
     * HANDLE UNKNOWN ERRORS
     */
    private static function handleUnknownException(
    Throwable $e
): void {

    http_response_code(500);

    echo '<pre>';

    echo "CLASS:\n";
    echo get_class($e);

    echo "\n\nMESSAGE:\n";
    echo $e->getMessage();

    echo "\n\nFILE:\n";
    echo $e->getFile();

    echo "\n\nLINE:\n";
    echo $e->getLine();

    echo "\n\nTRACE:\n";
    echo $e->getTraceAsString();

    echo '</pre>';

    exit;
}

    /**
     * RENDER ERROR PAGE
     */
    private static function renderErrorPage(
        int $code,
        string $message
    ): string {

        return "

        <!DOCTYPE html>

        <html lang='en'>

        <head>

            <meta charset='UTF-8'>

            <title>Error {$code}</title>

            <style>

                body {

                    font-family: Arial, sans-serif;
                    background: #f5f5f5;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                }

                .error-box {

                    background: white;
                    padding: 40px;
                    border-radius: 10px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    text-align: center;
                }

                h1 {

                    color: #dc3545;
                    margin-bottom: 10px;
                }

                p {

                    color: #666;
                }

            </style>

        </head>

        <body>

            <div class='error-box'>

                <h1>{$code}</h1>

                <p>{$message}</p>

            </div>

        </body>

        </html>
        ";
    }

    /**
     * LOG ERRORS
     */
    private static function log(
        Throwable $e
    ): void {

        $message = sprintf(

            "[%s]\n%s\n\n",

            date('Y-m-d H:i:s'),

            (string) $e

        );

        /**
         * LOG DIRECTORY
         */
        $logDir = BASE_PATH .
            '/storage/logs';

        /**
         * CREATE DIRECTORY
         */
        if (!is_dir($logDir)) {

            mkdir(
                $logDir,
                0777,
                true
            );
        }

        /**
         * WRITE LOG
         */
        file_put_contents(

            $logDir .
            '/error.log',

            $message,

            FILE_APPEND

        );
    }
}