<?php

namespace App\Helper;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    /**
     * @param string      $status
     * @param string|null $message
     * @param array|null  $data
     * @param int         $statusCode
     *
     * @return JsonResponse
     */
    public static function success(
        string $status = 'success',
        string $message = null,
        array $data = null,
        int $statusCode = 200
    ): JsonResponse {
        return response()->json(
            [
                'status'  => $status,
                'message' => $message,
                'data'    => $data,
            ], $statusCode
        );
    }

    /**
     * @param string      $status
     * @param string|null $message
     * @param int         $statusCode
     *
     * @return JsonResponse
     */
    public static function error(
        string $status = 'error',
        string $message = null,
        int $statusCode = 500
    ): JsonResponse {
        return response()->json(
            [
                'status'  => $status,
                'message' => $message,
            ], $statusCode
        );
    }
}
