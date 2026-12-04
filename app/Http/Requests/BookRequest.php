<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = (bool) $this->route('id');

        return [
            'title' => 'required|string|min:2|max:255',
            'author_id' => 'required|exists:authors,id',
            'genre_id' => 'required|exists:genres,id',
            'description' => 'required|string|min:10|max:255',
            'img' => ($isUpdate ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg,webp|max:2048',
            'degrees' => 'required|array',
            'degrees.Краткая' => 'required|string|min:10',
            'degrees.Стандартная' => 'required|string|min:10',
            'degrees.Расширенная' => 'required|string|min:10',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Название книги обязательно для заполнения',
            'title.min' => 'Название книги не может быть короче 2 символов',
            'title.max' => 'Название книги не должно превышать 255 символов',
            'author_id.required' => 'Выберите автора',
            'author_id.exists' => 'Выбранный автор не найден',
            'genre_id.required' => 'Выберите жанр',
            'genre_id.exists' => 'Выбранный жанр не найден',
            'description.required' => 'Описание книги обязательно для заполнения',
            'description.min' => 'Описание книги не может быть короче 10 символов',
            'description.max' => 'Описание книги не должно превышать 255 символов',
            'img.required' => 'Загрузите обложку книги',
            'img.image' => 'Файл обложки должен быть изображением',
            'img.mimes' => 'Допустимые форматы обложки: jpeg, png, jpg, webp',
            'img.max' => 'Размер обложки не должен превышать 2 МБ',
            'degrees.Краткая.required' => 'Заполните текст краткого пересказа',
            'degrees.Краткая.min' => 'Текст краткого пересказа не может быть короче 10 символов',
            'degrees.Стандартная.required' => 'Заполните текст стандартного пересказа',
            'degrees.Стандартная.min' => 'Текст стандартного пересказа не может быть короче 10 символов',
            'degrees.Расширенная.required' => 'Заполните текст расширенного пересказа',
            'degrees.Расширенная.min' => 'Текст расширенного пересказа не может быть короче 10 символов',
        ];
    }
}
