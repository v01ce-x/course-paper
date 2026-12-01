<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Роман',
            'Рассказ',
            'Повесть',
            'Стих',
            'Научный',
            'Учебный',
            'Библиография',
            'Справочный',
            'Публицистика',
            'Фантастика',
            'Фэнтези',
            'Детектив',
            'Драма',
            'Приключения',
        ];

        foreach ($genres as $name) {
            Genre::firstOrCreate(['genre' => $name]);
        }
    }
}
