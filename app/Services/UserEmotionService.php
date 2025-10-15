<?php

namespace App\Services;

use App\Repository\UserEmotionRepository;
use App\Exceptions\AppException;

class UserEmotionService
{
    protected UserEmotionRepository $repository;

    /**
     * Create a new class instance.
     */
    public function __construct(UserEmotionRepository $repository)
    {
        $this->repository = $repository;
    }
    
    /**
     * @param array $data
     * 
     * @throws AppException
     * @return array
     */
    public function createEmotion(array $data): array
    {
        $emotion = $this->repository->create($data);

        return $emotion->toArray();
    }

    /**
     * @param string $date
     * @param array  $data
     * 
     * @throws AppException
     * @return array
     */
    public function updateEmotion(string $date, array $data): array
    {
        $emotion = $this->repository->update($date, $data);

        return $emotion->toArray();
    }

    /**
     * @param string $date
     *
     * @throws AppException
     * @return void
     */
    public function deleteEmotion(string $date): void
    {
        $this->repository->delete($date);
    }
}
