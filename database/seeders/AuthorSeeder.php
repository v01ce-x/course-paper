<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            ['first_name' => 'Лев', 'last_name' => 'Толстой', 'middle_name' => 'Николаевич'],
            ['first_name' => 'Александр', 'last_name' => 'Пушкин', 'middle_name' => 'Сергеевич'],
            ['first_name' => 'Михаил', 'last_name' => 'Лермонтов', 'middle_name' => 'Юрьевич'],
            ['first_name' => 'Фёдор', 'last_name' => 'Достоевский', 'middle_name' => 'Михайлович'],
            ['first_name' => 'Николай', 'last_name' => 'Гоголь', 'middle_name' => 'Васильевич'],
            ['first_name' => 'Антон', 'last_name' => 'Чехов', 'middle_name' => 'Павлович'],
            ['first_name' => 'Михаил', 'last_name' => 'Булгаков', 'middle_name' => 'Афанасьевич'],
            ['first_name' => 'Иван', 'last_name' => 'Тургенев', 'middle_name' => 'Сергеевич'],
            ['first_name' => 'Александр', 'last_name' => 'Куприн', 'middle_name' => 'Иванович'],
            ['first_name' => 'Аркадий', 'last_name' => 'Стругацкий', 'middle_name' => 'Натанович'],
            ['first_name' => 'Александр', 'last_name' => 'Беляев', 'middle_name' => 'Романович'],
            ['first_name' => 'Сергей', 'last_name' => 'Лукьяненко', 'middle_name' => 'Васильевич'],
            ['first_name' => 'Дмитрий', 'last_name' => 'Глуховский', 'middle_name' => 'Алексеевич'],
            ['first_name' => 'Жюль', 'last_name' => 'Верн', 'middle_name' => null],
            ['first_name' => 'Борис', 'last_name' => 'Акунин', 'middle_name' => null],
        ];

        foreach ($authors as $author) {
            Author::firstOrCreate(
                ['first_name' => $author['first_name'], 'last_name' => $author['last_name']],
                ['middle_name' => $author['middle_name']]
            );
        }
    }
}
