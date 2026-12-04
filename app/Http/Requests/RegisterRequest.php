<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'FIO' => 'required|string|min:2|max:255|regex:/^[а-яА-ЯёЁ\s-]+$/u',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'FIO.required' => 'ФИО обязательно для заполнения',
            'FIO.regex' => 'ФИО должно содержать только кириллицу',
            'FIO.max' => 'ФИО не должно превышать 255 символов',
            'FIO.min' => 'ФИО не может быть меньше 2 символов',
            'email.required' => 'Почта обязательна для заполнения',
            'email.email' => 'Не подходящий формат почты',
            'email.unique' => 'Пользователь с такой почтой уже существует',
            'password.min' => 'Минимальная длина пароля 6 символов',
            'password.confirmed' => 'Пароли не совпадают',
        ];
    }
}
