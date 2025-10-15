<?php

namespace App\Http\Requests\UserEmotion;

use App\Http\Requests\Request;
use Illuminate\Contracts\Validation\ValidationRule;

class CreateRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'emotion_rate' => ['required', 'integer', 'min:1', 'max:10'],
            'date'         => ['required', 'date'],
        ];
    }

    /**
     * @return array
     */
    public function attributes(): array
    {
        return [
            'emotion_rate' => __('validation.attributes.user_emotion.emotion_rate'),
            'date' => __('validation.attributes.user_emotion.date'),
        ];
    }
}
