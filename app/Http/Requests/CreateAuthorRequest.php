<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateAuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|min:2|max:50|regex:/^[а-яА-ЯёЁ\s-]+$/u',
            'last_name' => 'required|string|min:2|max:50|regex:/^[а-яА-ЯёЁ\s-]+$/u',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'Имя обязательно для заполнения',
            'first_name.regex' => 'Имя должно содержать только кириллицу',
            'first_name.max' => 'Имя не должно превышать 255 символов',
            'first_name.min' => 'Имя не может быть меньше 2 символов',
            'last_name.required' => 'Фамилия обязательна для заполнения',
            'last_name.regex' => 'Фамилия должна содержать только кириллицу',
            'last_name.max' => 'Фамилия не должна превышать 255 символов',
            'last_name.min' => 'Фамилия не может быть меньше 2 символов',
        ];
    }
}
