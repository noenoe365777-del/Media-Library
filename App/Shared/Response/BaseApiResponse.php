<?php

namespace App\Shared\Response;

class BaseApiResponse
{
    /**
     * SUCCESS RESPONSE
     */
    public static function success(

        mixed $data = null,

        string $message = 'Success',

        int $code = 200

    ): array {

        return [

            'success' => true,

            'code' => $code,

            'message' => $message,

            'data' => $data

        ];
    }

    /**
     * ERROR RESPONSE
     */
    public static function error(

        string $message,

        int $code = 500,

        mixed $errors = null

    ): array {

        return [

            'success' => false,

            'code' => $code,

            'message' => $message,

            'errors' => $errors

        ];
    }
}