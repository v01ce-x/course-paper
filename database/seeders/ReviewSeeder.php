<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\Concerns\FitsTextToLimit;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    use FitsTextToLimit;

    public function run(): void
    {
        $users = User::all()->keyBy('email');
        $books = Book::all()->keyBy('title');

        $reviewsByBook = [
            'Война и мир' => [
                ['email' => 'elena.smirnova@example.com', 'rating' => 5, 'text' => 'Монументальное произведение! Очень удобно освежить сюжетную линию Болконских и Ростовых перед экзаменом.'],
                ['email' => 'mikhail.vasiliev@example.com', 'rating' => 5, 'text' => 'Отличная выжимка по ключевым событиям 1812 года и философским взглядам Толстого.'],
                ['email' => 'admin@admin.com', 'rating' => 5, 'text' => 'Классика мировой литературы. В расширенном варианте хорошо переданы все основные линии романа.'],
            ],
            'Анна Каренина' => [
                ['email' => 'anna.kuznetsova@example.com', 'rating' => 5, 'text' => 'Очень глубоко показан контраст между линиями Анны и Левина. Прочитала пересказ на одном дыхании.'],
                ['email' => 'olga.morozova@example.com', 'rating' => 4, 'text' => 'Хорошо структурированный пересказ, помогает не запутаться в мотивах персонажей.'],
            ],
            'Кавказский пленник' => [
                ['email' => 'ivan.petrov@example.com', 'rating' => 5, 'text' => 'Отличная история о мужестве и силе духа, пересказ читается очень живо.'],
                ['email' => 'dmitry.sokolov@example.com', 'rating' => 4, 'text' => 'Помогло быстро вспомнить сюжет по школьной программе.'],
            ],
            'Евгений Онегин' => [
                ['email' => 'elena.smirnova@example.com', 'rating' => 5, 'text' => 'Передана вся суть произведения, особенно сцены с письмом Татьяны и финальной встречей.'],
                ['email' => 'admin@admin.com', 'rating' => 5, 'text' => 'Удобно для повторения перед уроками литературы и экзаменами.'],
            ],
            'Капитанская дочка' => [
                ['email' => 'mikhail.vasiliev@example.com', 'rating' => 5, 'text' => 'Моя любимая повесть со школы. Краткое изложение очень точное и без воды.'],
                ['email' => 'ivan.petrov@example.com', 'rating' => 5, 'text' => 'Хорошо раскрыта тема чести и образ Пугачёва.'],
            ],
            'Дубровский' => [
                ['email' => 'anna.kuznetsova@example.com', 'rating' => 5, 'text' => 'Динамичный сюжет, перечитала пересказ с большим удовольствием.'],
                ['email' => 'olga.morozova@example.com', 'rating' => 4, 'text' => 'Удобно освежить детали истории Дефоржа и Верейского.'],
            ],
            'Герой нашего времени' => [
                ['email' => 'dmitry.sokolov@example.com', 'rating' => 5, 'text' => 'Очень помогла правильная последовательность и смысл всех пяти частей романа.'],
                ['email' => 'elena.smirnova@example.com', 'rating' => 5, 'text' => 'Один из самых глубоких портретов «лишнего человека» в литературе.'],
            ],
            'Мцыри' => [
                ['email' => 'mikhail.vasiliev@example.com', 'rating' => 5, 'text' => 'Очень сильная романтическая поэма. Краткое содержание передаёт весь накал исповеди.'],
                ['email' => 'admin@admin.com', 'rating' => 5, 'text' => 'Отличное переложение сюжета, легко вспоминаются ключевые эпизоды.'],
            ],
            'Преступление и наказание' => [
                ['email' => 'elena.smirnova@example.com', 'rating' => 5, 'text' => 'Очень ясно изложена суть теории Раскольникова и роль Сони Мармеладовой.'],
                ['email' => 'ivan.petrov@example.com', 'rating' => 5, 'text' => 'Обязательно к прочтению. Помогло быстро подготовиться к сочинению.'],
                ['email' => 'olga.morozova@example.com', 'rating' => 4, 'text' => 'Плотный и понятный пересказ непростого романа.'],
            ],
            'Идиот' => [
                ['email' => 'anna.kuznetsova@example.com', 'rating' => 5, 'text' => 'Очень трогательный и горький роман. Пересказ хорошо передаёт трагедию Мышкина.'],
                ['email' => 'dmitry.sokolov@example.com', 'rating' => 4, 'text' => 'Понятно показан любовный треугольник и финал с Рогожиным.'],
            ],
            'Братья Карамазовы' => [
                ['email' => 'mikhail.vasiliev@example.com', 'rating' => 5, 'text' => 'Сложнейшее произведение разложено по полочкам. Особенно ценно для понимания позиций всех братьев.'],
                ['email' => 'admin@admin.com', 'rating' => 5, 'text' => 'Мощная философская классика, отличный расширенный пересказ.'],
            ],
            'Мёртвые души' => [
                ['email' => 'ivan.petrov@example.com', 'rating' => 5, 'text' => 'Все помещики и схема Чичикова описаны очень чётко и ярко!'],
                ['email' => 'elena.smirnova@example.com', 'rating' => 5, 'text' => 'Перечитывала перед зачётом — запомнила всех персонажей без труда.'],
            ],
            'Шинель' => [
                ['email' => 'olga.morozova@example.com', 'rating' => 5, 'text' => 'Очень трогательная и грустная повесть, тема «маленького человека» раскрыта идеально.'],
                ['email' => 'mikhail.vasiliev@example.com', 'rating' => 4, 'text' => 'Лаконично и по делу, включая мистический финал.'],
            ],
            'Тарас Бульба' => [
                ['email' => 'dmitry.sokolov@example.com', 'rating' => 5, 'text' => 'Мощная, эпическая повесть! Пересказ не упустил ни одной важной сцены.'],
                ['email' => 'ivan.petrov@example.com', 'rating' => 5, 'text' => 'Очень ярко описана трагедия выбора между долгом и чувством.'],
            ],
            'Вишнёвый сад' => [
                ['email' => 'anna.kuznetsova@example.com', 'rating' => 5, 'text' => 'Очень тонко передана чеховская атмосфера прощания с прошлым.'],
                ['email' => 'elena.smirnova@example.com', 'rating' => 4, 'text' => 'Помогло разобрать роли всех ключевых героев перед театральной постановкой.'],
            ],
            'Дама с собачкой' => [
                ['email' => 'olga.morozova@example.com', 'rating' => 5, 'text' => 'Нежный и очень жизненный рассказ, пересказ бережно сохраняет настроение Чехова.'],
                ['email' => 'admin@admin.com', 'rating' => 5, 'text' => 'Лаконичное и точное изложение сюжета.'],
            ],
            'Палата № 6' => [
                ['email' => 'mikhail.vasiliev@example.com', 'rating' => 5, 'text' => 'Сильнейшая вещь о равнодушии и жестокости среды. Пересказ очень точный.'],
                ['email' => 'dmitry.sokolov@example.com', 'rating' => 5, 'text' => 'Хорошо показан философский спор Рагина и Громова.'],
            ],
            'Мастер и Маргарита' => [
                ['email' => 'elena.smirnova@example.com', 'rating' => 5, 'text' => 'Моя самая любимая книга! Отлично показаны все три сюжетные линии.'],
                ['email' => 'anna.kuznetsova@example.com', 'rating' => 5, 'text' => 'Шикарное изложение и линии Воланда, и истории Пилата.'],
                ['email' => 'admin@admin.com', 'rating' => 5, 'text' => 'Подробный и очень качественный пересказ бессмертного романа.'],
            ],
            'Собачье сердце' => [
                ['email' => 'ivan.petrov@example.com', 'rating' => 5, 'text' => 'Очень остроумная сатира, в пересказе сохранены все главные акценты.'],
                ['email' => 'mikhail.vasiliev@example.com', 'rating' => 5, 'text' => 'Перечитывал много раз — отличная выжимка!'],
            ],
            'Отцы и дети' => [
                ['email' => 'elena.smirnova@example.com', 'rating' => 5, 'text' => 'Очень ясно показаны взгляды Базарова и почему он проиграл в столкновении с любовью.'],
                ['email' => 'olga.morozova@example.com', 'rating' => 4, 'text' => 'Отличная шпаргалка к уроку литературы.'],
            ],
            'Пикник на обочине' => [
                ['email' => 'dmitry.sokolov@example.com', 'rating' => 5, 'text' => 'Легендарная книга, пересказ передаёт и атмосферу Зоны, и философский финал.'],
                ['email' => 'admin@admin.com', 'rating' => 5, 'text' => 'Идеально схвачена суть «пикника» и драма Шухарта.'],
            ],
            'Человек-амфибия' => [
                ['email' => 'elena.smirnova@example.com', 'rating' => 5, 'text' => 'Очень светлый и в то же время грустный роман. Прекрасный пересказ!'],
                ['email' => 'anna.kuznetsova@example.com', 'rating' => 4, 'text' => 'Сразу вспомнилось детство и история Ихтиандра и Гуттиэре.'],
            ],
            'Таинственный остров' => [
                ['email' => 'mikhail.vasiliev@example.com', 'rating' => 5, 'text' => 'Лучшая книга о выживании и силе науки! Отлично раскрыта связь с капитаном Немо.'],
                ['email' => 'ivan.petrov@example.com', 'rating' => 5, 'text' => 'Очень увлекательное изложение, хочется перечитать целиком.'],
            ],
            'Ночной дозор' => [
                ['email' => 'admin@admin.com', 'rating' => 5, 'text' => 'Великолепное городское фэнтези. Расширенный пересказ отлично объясняет интригу Дозоров!'],
                ['email' => 'elena.smirnova@example.com', 'rating' => 5, 'text' => 'Очень атмосферно, даже в краткой версии сохранена философия книги.'],
            ],
            'Метро 2033' => [
                ['email' => 'dmitry.sokolov@example.com', 'rating' => 5, 'text' => 'Пробирающая атмосфера подземки и сильный неожиданный финал!'],
                ['email' => 'mikhail.vasiliev@example.com', 'rating' => 4, 'text' => 'Пересказ очень бодро проводит через все ключевые станции маршрута Артёма.'],
            ],
            'Азазель' => [
                ['email' => 'anna.kuznetsova@example.com', 'rating' => 5, 'text' => 'Отличная детективная интрига, очень живо описано становление Фандорина.'],
                ['email' => 'ivan.petrov@example.com', 'rating' => 5, 'text' => 'Стильно и увлекательно, финал всегда бьёт в самое сердце.'],
            ],
            'Гранатовый браслет' => [
                ['email' => 'olga.morozova@example.com', 'rating' => 5, 'text' => 'Очень светлое и щемящее произведение. Прочитала пересказ с комом в горле.'],
                ['email' => 'elena.smirnova@example.com', 'rating' => 5, 'text' => 'Отлично переданы музыка и настроение повести Куприна.'],
            ],
            'Дневник писателя' => [
                ['email' => 'admin@admin.com', 'rating' => 4, 'text' => 'Хороший обзор публицистики Достоевского для общего кругозора.'],
                ['email' => 'dmitry.sokolov@example.com', 'rating' => 5, 'text' => 'Понятно структурированы основные темы «Дневника» и включённые рассказы.'],
            ],
            'История Пугачёва' => [
                ['email' => 'mikhail.vasiliev@example.com', 'rating' => 5, 'text' => 'Очень интересно узнать, как Пушкин собирал реальный материал для «Капитанской дочки».'],
                ['email' => 'ivan.petrov@example.com', 'rating' => 4, 'text' => 'Чёткий обзор исторического исследования.'],
            ],
            'Азбука' => [
                ['email' => 'elena.smirnova@example.com', 'rating' => 5, 'text' => 'Замечательное напоминание о педагогическом таланте Толстого и его детских рассказах.'],
                ['email' => 'anna.kuznetsova@example.com', 'rating' => 5, 'text' => 'Очень тёплый обзор, сразу захотелось перечитать «Филипка» и «Прыжок».'],
            ],
        ];

        foreach ($reviewsByBook as $title => $reviews) {
            $book = $books->get($title);
            if (!$book) {
                continue;
            }

            foreach ($reviews as $index => $review) {
                $user = $users->get($review['email']);
                if (!$user) {
                    continue;
                }

                $timestamp = $book->created_at?->copy()->addHours($index + 1) ?? now();

                Review::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'book_id' => $book->id,
                    ],
                    [
                        'rating' => $review['rating'],
                        'text' => $this->fitToLimit($review['text'], 255),
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]
                );
            }
        }
    }
}
