<?php

namespace App\Http\Requests\Auth;

use Exception;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AuthRegister extends FormRequest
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
            'first_name' => 'required',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:5|max:20',
        ];
    }

    /**
     * @param Validator $validator
     *
     * @return Exception
     */
    protected function failedValidation(Validator $validator): Exception
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => __('validation.common_validation_failed'),
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}
