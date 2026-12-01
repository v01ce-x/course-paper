<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rating' => 'required|integer|min:1|max:5',
            'text' => 'required|string|min:20|max:255'
        ];
    }

    public function messages(): array
    {
        return [
            'rating.integer' => 'Рейтинг должен быть числом',
            'rating.max' => 'Максимальный рейтинг 5',
            'rating.min' => 'Минимальный рейтинг 1',
            'rating.required' => 'Рейтинг обязателен',
            'text.required' => 'Комментарий обязателен',
            'text.string' => 'Комментарий должен быть строкой',
            'text.min' => 'Минимальная длина текста 20 символов',
            'taxt.max' => 'Максимальная длина текста 255 символов',
        ];
    }
}
