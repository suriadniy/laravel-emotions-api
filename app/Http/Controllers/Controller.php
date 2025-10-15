<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Helper\ApiResponse;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

abstract class Controller
{
    # STATUS KEYWORD
    public const SUCCESS_STATUS = 'success';
    public const ERROR_STATUS   = 'error';

    # STATUS CODE
    public const SUCCESS          = 200;
    public const CREATED          = 201;
    public const ERROR            = 500;
    public const VALIDATION_ERROR = 422;

    /**
     * @return string
     */
    public static function getSuccessMessage(): string
    {
        return __('auth.success');
    }

    /**
     * @return string
     */
    public static function getFailedMessage(): string
    {
        return __('auth.failed');
    }

    /**
     * @return string
     */
    public static function getExceptionMessage(): string
    {
        return __('auth.exception');
    }

    /**
     * @return string
     */
    public static function getInvalidCredentialsMessage(): string
    {
        return __('auth.invalid_credentials');
    }

    /**
     * @return string
     */
    public static function getUserNotFoundMessage(): string
    {
        return __('auth.user_not_found');
    }

    /**
     * @return string
     */
    public static function getUserLoggedOutMessage(): string
    {
        return __('auth.user_logged_out');
    }

    /**
     * @return string
     */
    public static function getDeletedSuccessMessage(): string
    {
        return __('auth.deleted_success');
    }

    /**
     * @return string
     */
    public static function getDeletedFailedMessage(): string
    {
        return __('auth.deleted_failed');
    }

    /**
     * Execute a service call with standardized exception handling
     *
     * @param callable $serviceCall The service method to execute
     * @param string $successMessage Success message or translation key
     * @param string $logContext Context for error logging
     * @param int $successStatusCode HTTP status code for success (default: 200)
     * @param mixed $defaultData Default data to return on success if service returns null
     *
     * @return JsonResponse
     */
    protected function executeWithExceptionHandling(
        callable $serviceCall,
        string $successMessage = '',
        string $logContext = '',
        int $successStatusCode = self::SUCCESS,
        mixed $defaultData = null
    ): JsonResponse {
        try {
            $result = $serviceCall();
            $data = $result ?? $defaultData;
            $message = $successMessage ?: self::getSuccessMessage();

            return ApiResponse::success(
                status: self::SUCCESS_STATUS,
                message: $message,
                data: $data,
                statusCode: $successStatusCode
            );
        } catch (AppException $e) {
            return ApiResponse::error(
                status: self::ERROR_STATUS,
                message: $e->getMessage(),
                statusCode: self::ERROR
            );
        } catch (Exception $e) {
            $context = $logContext ? " while $logContext" : '';
            Log::error("Exception occurred$context: " . $e->getMessage());

            return ApiResponse::error(
                status: self::ERROR_STATUS,
                message: self::getExceptionMessage(),
                statusCode: self::ERROR
            );
        }
    }
}
