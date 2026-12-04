@extends('layouts.app', ['title' => 'Админ-панель - Кратко Читай'])

@section('content')
<div class="max-w-295 mx-auto">
    {{-- Заголовок админ-панели --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 sm:gap-5 mb-6 sm:mb-7">
        <div>
            <span class="inline-block px-2.5 py-1 bg-primary-badge dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-full text-xs font-semibold mb-2.5">
                Панель администратора
            </span>
            <h1 class="text-2xl sm:text-[26px] font-bold text-text-main dark:text-white mb-1">Админ-панель</h1>
        </div>

        <div class="flex gap-3 items-center w-full sm:w-auto">
            <a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-[#161926] text-text-main dark:text-neutral-200 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800 hover:border-gray-300 dark:hover:border-neutral-600 transition-colors">
                <span>Перейти в каталог</span>
                <x-ui.icon name="arrow_external" class="w-4 h-4" />
            </a>
        </div>
    </div>

    {{-- Статистика (заглушка под будущую логику) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5 mb-6 sm:mb-7">
        <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.05)] transition-colors">
            <div class="text-xs uppercase tracking-wider text-gray-400 dark:text-neutral-500 font-semibold mb-2">Книги</div>
            <div class="text-2xl font-bold text-text-main dark:text-white">{{ $bookCount }}</div>
            <div class="text-xs text-neutral-500 dark:text-neutral-400 mt-1">Всего в каталоге</div>
        </div>

        <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.05)] transition-colors">
            <div class="text-xs uppercase tracking-wider text-gray-400 dark:text-neutral-500 font-semibold mb-2">Отзывы</div>
            <div class="text-2xl font-bold text-text-main dark:text-white">{{ $reviewCount }}</div>
            <div class="text-xs text-neutral-500 dark:text-neutral-400 mt-1">Комментариев читателей</div>
        </div>

        <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.05)] transition-colors">
            <div class="text-xs uppercase tracking-wider text-gray-400 dark:text-neutral-500 font-semibold mb-2">Пользователи</div>
            <div class="text-2xl font-bold text-text-main dark:text-white">{{ $userCount }}</div>
            <div class="text-xs text-neutral-500 dark:text-neutral-400 mt-1">Зарегистрировано</div>
        </div>

        <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-5 shadow-[0_2px_8px_rgba(0,0,0,0.05)] transition-colors">
            <div class="text-xs uppercase tracking-wider text-gray-400 dark:text-neutral-500 font-semibold mb-2">Жанры</div>
            <div class="text-2xl font-bold text-text-main dark:text-white">{{ $genreCount }}</div>
            <div class="text-xs text-neutral-500 dark:text-neutral-400 mt-1">Категорий на сайте</div>
        </div>
    </div>

    {{-- Основные разделы админ-панели --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
        {{-- Управление книгами --}}
        <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-5 sm:p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)] flex flex-col justify-between gap-5 sm:gap-6 transition-colors">
            <div>
                <div class="flex items-center justify-between flex-wrap gap-2.5 mb-4 pb-3.5 border-b border-border-subtle dark:border-neutral-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-[10px] bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] flex items-center justify-center shrink-0">
                            <x-ui.icon name="book" class="w-5 h-5" />
                        </div>
                        <h2 class="text-lg font-semibold text-text-main dark:text-white">Книги</h2>
                    </div>
                    <span class="inline-block px-2 py-0.5 bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-[5px] text-xs font-medium">Каталог</span>
                </div>

                <p class="text-sm text-neutral-500 dark:text-neutral-400 leading-relaxed">
                    Добавление новых книг, редактирование названия, описания, обложки, автора, жанра и степеней подробности пересказа, а также удаление изданий.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row sm:flex-wrap gap-2.5">
                <a href="{{ route('admin.books') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-[10px] bg-primary text-white hover:bg-primary-hover transition-colors">
                    Список книг
                </a>
                <a href="{{ route('admin.book.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-primary/40 bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] hover:bg-primary-soft dark:hover:bg-primary/30 transition-colors">
                    + Добавить книгу
                </a>
            </div>
        </div>

        {{-- Авторы --}}
        <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-5 sm:p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)] flex flex-col justify-between gap-5 sm:gap-6 transition-colors">
            <div>
                <div class="flex items-center justify-between flex-wrap gap-2.5 mb-4 pb-3.5 border-b border-border-subtle dark:border-neutral-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-[10px] bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] flex items-center justify-center shrink-0">
                            <x-ui.icon name="user" class="w-5 h-5" />
                        </div>
                        <h2 class="text-lg font-semibold text-text-main dark:text-white">Авторы</h2>
                    </div>
                    <span class="inline-block px-2 py-0.5 bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-[5px] text-xs font-medium">Справочник</span>
                </div>

                <p class="text-sm text-neutral-500 dark:text-neutral-400 leading-relaxed">
                    Добавление новых авторов (фамилия, имя, отчество) и управление списком авторов для привязки к книгам каталога.
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('admin.authors') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-[10px] bg-primary text-white hover:bg-primary-hover transition-colors">
                    Список и добавление
                </a>
            </div>
        </div>

        {{-- Модерация комментариев и отзывов --}}
        <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-5 sm:p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)] flex flex-col justify-between gap-5 sm:gap-6 transition-colors">
            <div>
                <div class="flex items-center justify-between flex-wrap gap-2.5 mb-4 pb-3.5 border-b border-border-subtle dark:border-neutral-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-[10px] bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] flex items-center justify-center shrink-0">
                            <x-ui.icon name="comment" class="w-5 h-5" />
                        </div>
                        <h2 class="text-lg font-semibold text-text-main dark:text-white">Комментарии и отзывы</h2>
                    </div>
                    <span class="inline-block px-2 py-0.5 bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-[5px] text-xs font-medium">Модерация</span>
                </div>

                <p class="text-sm text-neutral-500 dark:text-neutral-400 leading-relaxed">
                    Создание рецензий от имени редакции, проверка отзывов читателей, закрепление полезных комментариев и удаление спама.
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('admin.reviews') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-[10px] bg-primary text-white hover:bg-primary-hover transition-colors">
                    Модерация комментариев
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
