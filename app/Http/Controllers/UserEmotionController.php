<?php

namespace App\Http\Controllers;

use App\Services\UserEmotionService;
use App\Http\Requests\UserEmotion\CreateRequest;
use App\Http\Requests\UserEmotion\UpdateRequest;
use Illuminate\Http\JsonResponse;

class UserEmotionController extends Controller
{
     protected UserEmotionService $userEmotionService;

    /**
     * @param UserEmotionService $userEmotionService
     */
    public function __construct(UserEmotionService $userEmotionService)
    {
        $this->userEmotionService = $userEmotionService;
    }

    /**
     * @param CreateRequest $request
     *
     * @return JsonResponse
     */
    public function store(CreateRequest $request): JsonResponse
    {
        return $this->executeWithExceptionHandling(
            serviceCall: fn() => $this->userEmotionService->createEmotion($request->validated()),
            successMessage: __('app.emotions.created_successfully'),
            logContext: 'creating emotion'
        );
    }

    /**
     * @param UpdateRequest $request
     * @param string        $date
     * 
     * @return JsonResponse
     */
    public function update(UpdateRequest $request, string $date): JsonResponse
    {
        return $this->executeWithExceptionHandling(
            serviceCall: fn() => $this->userEmotionService->updateEmotion($date, $request->validated()),
            successMessage: __('app.emotions.updated_successfully'),
            logContext: "updating emotion #$date"
        );
    }

    /**
     * @param string $date
     *
     * @return JsonResponse
     */
    public function destroy(string $date): JsonResponse
    {
        return $this->executeWithExceptionHandling(
            serviceCall: fn() => $this->userEmotionService->deleteEmotion($date),
            successMessage: __('app.emotions.deleted_successfully'),
            logContext: "deleting emotion #$date"
        );
    }
}
