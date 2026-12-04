<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('phone')) {
            $this->merge([
                'phone' => preg_replace('/[^0-9]/', '', $this->phone),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'FIO' => 'required|string|min:2|max:255|regex:/^[а-яА-ЯёЁ\s-]+$/u',
            'phone' => ['required', 'string', 'regex:/^7\d{10}$/', 'unique:users,phone']
        ];
    }

    public function messages(): array
    {
        return [
            'FIO.required' => 'ФИО обязательно для заполнения',
            'FIO.regex' => 'ФИО должно содержать только кириллицу',
            'FIO.max' => 'ФИО не должно превышать 255 символов',
            'FIO.min' => 'ФИО не может быть меньше 2 символов',
            'phone.regex' => 'Введите корректный номер телефона полностью.',
        ];
    }
}
