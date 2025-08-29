<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): true
    {
        return true; // Измените на свою логику авторизации если нужно
    }

    public function rules(): array
    {
        return [
            'content' => 'required|string',
            'rating'  => 'required|integer|min:1|max:5',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'Ошибка валидации',
                'errors'  => $validator->errors()
            ], 422)
        );
    }

    public function messages(): array
    {
        return [
            'content.required' => 'Контент отзыва обязателен',
            'content.string'   => 'Контент должен быть строкой',
            'rating.required'  => 'Рейтинг обязателен',
            'rating.integer'   => 'Рейтинг должен быть целым числом',
            'rating.min'       => 'Рейтинг не может быть меньше 1',
            'rating.max'       => 'Рейтинг не может быть больше 5',
        ];
    }
}
