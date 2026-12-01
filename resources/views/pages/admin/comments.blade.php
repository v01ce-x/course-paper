@extends('layouts.app', ['title' => 'Админ: Управление комментариями'])

@section('content')
<div class="max-w-295 mx-auto">
    <div class="flex justify-between items-start gap-5 mb-7 flex-wrap">
        <div>
            <span class="inline-block px-2.5 py-1 bg-primary-badge text-primary rounded-full text-xs font-semibold mb-2.5">Панель администратора</span>
            <h1 class="text-[26px] font-bold text-text-main mb-1.5">Управление комментариями и отзывами</h1>
            <p class="text-sm text-neutral-500">Создание новых рецензий от имени администрации и модерация/удаление отзывов пользователей</p>
        </div>
        <div class="flex gap-3 items-center">
            <a href="{{ route('admin.book') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-gray-200 bg-white text-text-main hover:bg-[#F8F9FA] hover:border-gray-300 transition-colors">
                ← К списку книг
            </a>
            <a href="{{ route('review') }}" target="_blank" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-gray-200 bg-white text-text-main hover:bg-[#F8F9FA] hover:border-gray-300 transition-colors">
                Публичная страница отзывов ↗
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[420px_1fr] gap-6 items-start">
        {{-- Форма создания комментария / отзыва от администратора --}}
        <div class="bg-white border border-gray-200 rounded-[20px] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)]">
            <div class="flex justify-between items-center mb-5 pb-3.5 border-b border-border-subtle">
                <h2 class="text-lg font-semibold text-text-main">Создать отзыв / комментарий</h2>
                <span class="inline-block px-2 py-0.5 bg-primary-light text-primary rounded-[5px] text-xs font-medium">От лица системы</span>
            </div>

            <form action="#" method="POST" onsubmit="return false;" class="flex flex-col gap-4">
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-[#0A2843]">Книга</label>
                    <select class="w-full h-11 px-3.5 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-white">
                        <option value="1">Спецназ (Виктор Суворов)</option>
                        <option value="2">Тайна леса (Анна Волкова)</option>
                        <option value="3">Теория времени (Роберт Торн)</option>
                    </select>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-[#0A2843]">Автор комментария</label>
                    <input type="text" class="w-full h-11 px-3.5 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" placeholder="Например: Редакция «Кратко Читай»" value="Редакция «Кратко Читай»">
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-[#0A2843]">Оценка книги (рейтинг от 1 до 5)</label>
                    <select class="w-full h-11 px-3.5 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-white">
                        <option value="5">★★★★★ (5 звёзд - Отлично)</option>
                        <option value="4">★★★★☆ (4 звезды - Хорошо)</option>
                        <option value="3">★★★☆☆ (3 звезды - Нормально)</option>
                        <option value="2">★★☆☆☆ (2 звезды - Плохо)</option>
                        <option value="1">★☆☆☆☆ (1 звезда - Ужасно)</option>
                    </select>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-[#0A2843]">Текст комментария / рецензии</label>
                    <textarea class="w-full p-3.5 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA] resize-y leading-relaxed" rows="4" placeholder="Введите развёрнутый комментарий или рецензию..."></textarea>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="inline-flex items-center gap-2 text-sm text-text-main cursor-pointer">
                        <input type="checkbox" checked class="accent-primary">
                        <span>Закрепить комментарий в топе страницы отзывов</span>
                    </label>
                </div>

                <butto class="w-full inline-flex items-center justify-center px-4 py-3 text-sm font-semibold rounded-[10px] bg-primary text-white hover:bg-primary-hover transition-colors cursor-pointer mt-1">
                    Опубликовать комментарий
                </butto>
            </form>
        </div>

        {{-- Список существующих комментариев с возможностью удаления --}}
        <div class="bg-white border border-gray-200 rounded-[20px] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)]">
            <div class="flex justify-between items-center mb-5 pb-3.5 border-b border-border-subtle">
                <h2 class="text-lg font-semibold text-text-main">Существующие комментарии</h2>
                <span class="text-[13px] text-gray-400 font-medium">6 отзывов</span>
            </div>

            @php
                $adminComments = [
                    [
                        'id' => 1,
                        'name' => 'Александр Иванов',
                        'book' => 'Спецназ',
                        'date' => '12 мая 2025',
                        'rating' => 5,
                        'text' => 'Отличный сервис! Очень помогает быстро освежить в памяти сюжет перед экзаменом или важной встречей.',
                        'avatar' => asset('images/figma/img_1.png')
                    ],
                    [
                        'id' => 2,
                        'name' => 'Екатерина Смирнова',
                        'book' => 'Тайна леса',
                        'date' => '3 мая 2025',
                        'rating' => 5,
                        'text' => 'Краткие пересказы написаны живым и понятным языком, без потери ключевых идей автора. Рекомендую!',
                        'avatar' => asset('images/figma/img_2.png')
                    ],
                    [
                        'id' => 3,
                        'name' => 'Спамер_99 (Нарушение правил)',
                        'book' => 'Теория времени',
                        'date' => 'Вчера, 23:14',
                        'rating' => 1,
                        'text' => 'Переходите по ссылке в описании, там бесплатные промокоды и раскрутка аккаунтов telegram!',
                        'avatar' => asset('images/figma/img_4.png'),
                        'is_spam' => true
                    ],
                    [
                        'id' => 4,
                        'name' => 'Михаил Васильев',
                        'book' => 'Спецназ',
                        'date' => '28 апреля 2025',
                        'rating' => 4,
                        'text' => 'Очень удобный интерфейс читалки. Степень подробности — это прямо киллер-фича платформы.',
                        'avatar' => asset('images/figma/img_3.png')
                    ],
                ];
            @endphp

            <div class="flex flex-col gap-3.5">
                @foreach ($adminComments as $comm)
                    <div class="p-4 border rounded-[10px] bg-white flex flex-col gap-2.5 transition-colors {{ isset($comm['is_spam']) ? 'border-[#FFA8A8] bg-[#FFF9F9]' : 'border-gray-200' }}">
                        <div class="flex justify-between items-start gap-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $comm['avatar'] }}" alt="{{ $comm['name'] }}" class="w-9 h-9 rounded-full object-cover">
                                <div>
                                    <div class="text-sm font-semibold text-text-main flex items-center gap-2">
                                        {{ $comm['name'] }}
                                        @if(isset($comm['is_spam']))
                                            <span class="inline-block px-2 py-0.5 bg-[#FEECEB] text-[#E03131] rounded-[5px] text-xs font-medium">Спам / Жалоба</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        Книга: <strong>{{ $comm['book'] }}</strong> • {{ $comm['date'] }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex gap-0.5">
                                @for ($i = 0; $i < $comm['rating']; $i++)
                                    <img src="{{ asset('images/figma/star_icon.svg') }}" alt="★" class="w-3.5 h-3.5">
                                @endfor
                            </div>
                        </div>

                        <p class="text-sm leading-relaxed text-gray-600">
                            {{ $comm['text'] }}
                        </p>

                        <div class="flex gap-2 justify-end border-t border-border-subtle pt-2.5 mt-1">
                            <button type="button" class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] border border-gray-200 bg-white text-text-main hover:bg-[#F8F9FA] hover:border-gray-300 transition-colors cursor-pointer">
                                Ответить
                            </button>
                            <button type="button" class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] bg-accent-orange text-white hover:bg-[#D93815] transition-colors cursor-pointer">
                                Удалить комментарий
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
