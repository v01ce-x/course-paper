<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserBookSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all()->keyBy('email');
        $books = Book::all()->keyBy('title');

        $shelves = [
            'admin@admin.com' => [
                'Война и мир' => ['is_favourite' => true, 'is_read' => true],
                'Евгений Онегин' => ['is_favourite' => true, 'is_read' => true],
                'Преступление и наказание' => ['is_favourite' => true, 'is_read' => false],
                'Мастер и Маргарита' => ['is_favourite' => true, 'is_read' => true],
                'Пикник на обочине' => ['is_favourite' => true, 'is_read' => false],
                'Ночной дозор' => ['is_favourite' => false, 'is_read' => true],
                'Капитанская дочка' => ['is_favourite' => true, 'is_read' => true],
                'Мёртвые души' => ['is_favourite' => false, 'is_read' => true],
            ],
            'elena.smirnova@example.com' => [
                'Анна Каренина' => ['is_favourite' => true, 'is_read' => true],
                'Мастер и Маргарита' => ['is_favourite' => true, 'is_read' => true],
                'Гранатовый браслет' => ['is_favourite' => true, 'is_read' => false],
            ],
            'mikhail.vasiliev@example.com' => [
                'Таинственный остров' => ['is_favourite' => true, 'is_read' => true],
                'Палата № 6' => ['is_favourite' => false, 'is_read' => true],
                'Мцыри' => ['is_favourite' => true, 'is_read' => true],
            ],
            'dmitry.sokolov@example.com' => [
                'Пикник на обочине' => ['is_favourite' => true, 'is_read' => true],
                'Метро 2033' => ['is_favourite' => true, 'is_read' => false],
                'Герой нашего времени' => ['is_favourite' => false, 'is_read' => true],
            ],
        ];

        foreach ($shelves as $email => $booksMap) {
            $user = $users->get($email);
            if (!$user) {
                continue;
            }

            $syncData = [];
            foreach ($booksMap as $title => $pivot) {
                $book = $books->get($title);
                if ($book) {
                    $syncData[$book->id] = $pivot;
                }
            }

            if ($syncData !== []) {
                $user->books()->syncWithoutDetaching($syncData);
            }
        }
    }
}
