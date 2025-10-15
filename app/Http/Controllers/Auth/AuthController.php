<?php

namespace App\Http\Controllers\Auth;

use App\Helper\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AuthLogin;
use App\Http\Requests\Auth\AuthRegister;
use App\Http\Requests\Auth\RefreshTokenRequest;
use App\Services\AuthService;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthController extends Controller
{
    protected AuthService $authService;

    /**
     * @param AuthService $authService
     */
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * @param AuthRegister $request
     *
     * @return JsonResponse
     */
    public function register(AuthRegister $request): JsonResponse
    {
        try {
            $response = $this->authService->authRegister($request);

            if ($response) {
                return ApiResponse::success(
                    status: self::SUCCESS_STATUS,
                    message: self::getSuccessMessage(),
                    data: $response,
                    statusCode: self::SUCCESS
                );
            }

            return ApiResponse::error(
                status: self::ERROR_STATUS,
                message: self::getFailedMessage(),
                statusCode: self::ERROR
            );
        } catch (Exception $e) {
            Log::error('Exception occurred while registering user: ' . $e->getMessage());

            return ApiResponse::success(
                status: self::ERROR_STATUS,
                message: self::getExceptionMessage(),
                statusCode: self::ERROR
            );
        }
    }

    /**
     * @param AuthLogin $request
     *
     * @return JsonResponse
     */
    public function login(AuthLogin $request): JsonResponse
    {
        try {
            $loginResponse = $this->authService->userLogin($request);

            if (!$loginResponse) {
                return ApiResponse::error(
                    status: self::ERROR_STATUS,
                    message: self::getInvalidCredentialsMessage(),
                    statusCode: self::ERROR
                );
            }

            return ApiResponse::success(
                status: self::SUCCESS_STATUS,
                message: self::getSuccessMessage(),
                data: $loginResponse,
                statusCode: self::SUCCESS
            );
        } catch (Exception $e) {
            Log::error('Exception occurred while logging user: ' . $e->getMessage());

            return ApiResponse::success(
                status: self::ERROR_STATUS,
                message: self::getExceptionMessage(),
                statusCode: self::ERROR
            );
        }
    }

    /**
     * @return JsonResponse
     */
    public function userProfile(): JsonResponse
    {
        try {
            $authUser = $this->authService->userProfile();

            if (!$authUser) {
                return ApiResponse::error(
                    status: self::ERROR_STATUS,
                    message: self::getUserNotFoundMessage(),
                    statusCode: self::ERROR
                );
            }

            return ApiResponse::success(
                status: self::SUCCESS_STATUS,
                message: self::getSuccessMessage(),
                data: $authUser,
                statusCode: self::SUCCESS
            );
        } catch (Exception $e) {
            Log::error('Exception occurred while fetching user: ' . $e->getMessage());

            return ApiResponse::success(
                status: self::ERROR_STATUS,
                message: self::getExceptionMessage(),
                statusCode: self::ERROR
            );
        }
    }

    /**
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        try {
            $response = $this->authService->userLogout();

            if (!$response) {
                return ApiResponse::error(
                    status: self::ERROR_STATUS,
                    message: self::getUserNotFoundMessage(),
                    statusCode: self::ERROR
                );
            }

            return ApiResponse::success(
                status: self::SUCCESS_STATUS,
                message: self::getUserLoggedOutMessage(),
                statusCode: self::SUCCESS
            );
        } catch (Exception $e) {
            Log::error('Exception occurred while logout the user: ' . $e->getMessage());

            return ApiResponse::success(
                status: self::ERROR_STATUS,
                message: self::getExceptionMessage(),
                statusCode: self::ERROR
            );
        }
    }

    /**
     * @param RefreshTokenRequest $request
     *
     * @return JsonResponse
     * @throws AuthenticationException
     */
    public function refreshToken(RefreshTokenRequest $request): JsonResponse
    {
        try {
            $authResponse = $this->authService->refreshToken($request);

            if (!$authResponse) {
                throw new AuthenticationException('Unauthenticated');
            }

            return ApiResponse::success(
                status: self::SUCCESS_STATUS,
                message: self::getSuccessMessage(),
                data: $authResponse,
                statusCode: self::SUCCESS
            );
        } catch (AuthenticationException $e) {
            // For 401
            throw $e;
        } catch (Exception $e) {
            Log::error('Exception occurred while refreshing the tokens: ' . $e->getMessage());

            return ApiResponse::success(
                status: self::ERROR_STATUS,
                message: self::getExceptionMessage(),
                statusCode: self::ERROR
            );
        }
    }
}
