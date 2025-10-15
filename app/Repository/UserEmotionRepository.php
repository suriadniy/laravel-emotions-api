<?php

namespace App\Repository;

use App\Exceptions\AppException;
use App\Models\UserEmotion;
use Illuminate\Support\Arr;

class UserEmotionRepository
{
    /**
     * @param array $data
     *
     * @throws AppException
     * @return UserEmotion
     */
    public function create(array $data): UserEmotion
    {
        $currentUserId = auth()->id();
        $date = Arr::get($data, 'date');
        
        Arr::set($data, 'user_id', $currentUserId);

        $futureDate = now()->addDay()->toDateString();

        if ($date >= $futureDate) {
            throw new AppException(__('app.emotions.create.future_date_not_allowed'));
        }

        $exists = UserEmotion::where('user_id', $currentUserId)
            ->where('date', $date)
            ->exists();

        if ($exists) {
            throw new AppException(__('app.emotions.create.date_already_taken'));
        }
        
        return UserEmotion::create($data);
    }

    /**
     * @param string $date
     * @param array  $data
     *
     * @throws AppException
     * @return UserEmotion
     */
    public function update(string $date, array $data): UserEmotion
    {
        $currentUserId = auth()->id();

        $emotion = UserEmotion::where('user_id', $currentUserId)
            ->where('date', $date)
            ->first();

        if (!$emotion) {
            throw new AppException(__('app.emotions.update.emotion_not_found'));
        }

        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        if ($emotion->date !== $today && $emotion->date !== $yesterday) {
            throw new AppException(__('app.emotions.update.emotion_edit_time_restricted'));
        }

        $emotion->update($data);

        return $emotion;
    }

    /**
     * @param string $date
     *
     * @throws AppException
     * @return void
     */
    public function delete(string $date): void
    {
        $currentUserId = auth()->id();

        $emotion = UserEmotion::where('user_id', $currentUserId)
            ->where('date', $date)
            ->first();

        if (!$emotion) {
            throw new AppException(__('app.emotions.update.emotion_not_found'));
        }

        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();
        
        if ($emotion->date !== $today && $emotion->date !== $yesterday) {
            throw new AppException(__('app.emotions.delete.emotion_edit_time_restricted'));
        }

        $emotion->delete();
    }
}
