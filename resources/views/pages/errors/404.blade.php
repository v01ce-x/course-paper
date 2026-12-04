@extends('layouts.app', ['title' => 'Страница не найдена (404) - Кратко Читай'])

@section('content')
<div class="w-full max-w-145 mx-auto my-4 sm:my-10 bg-white dark:bg-[#161926] rounded-[20px] p-6 sm:p-11 shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-200 dark:border-neutral-800 text-center transition-colors">
    <span class="inline-block px-3 py-1 bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-full text-xs font-semibold mb-4">
        Ошибка 404
    </span>

    <div class="text-6xl sm:text-7xl font-bold text-primary dark:text-[#A99BFF] tracking-tight leading-none mb-4">
        404
    </div>

    <h1 class="text-xl sm:text-2xl font-bold text-black dark:text-white mb-3">
        Страница не найдена
    </h1>

    <p class="text-sm sm:text-base text-neutral-500 dark:text-neutral-400 leading-relaxed mb-7 sm:mb-8">
        Похоже, такой страницы не существует или она была перемещена. Попробуйте вернуться в каталог книг и продолжить чтение.
    </p>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3">
        <button
            type="button"
            onclick="window.history.length > 1 ? history.back() : window.location.href='{{ route('home') }}'"
            class="w-full sm:w-auto h-12 sm:h-12.5 px-6 rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800/80 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800 text-[#0A2843] dark:text-neutral-200 text-sm sm:text-base font-semibold inline-flex items-center justify-center gap-2 transition-colors cursor-pointer"
        >
            <x-ui.icon name="arrow_left" class="w-4 h-4" />
            <span>Назад</span>
        </button>

        <a
            href="{{ route('home') }}"
            class="w-full sm:w-auto h-12 sm:h-12.5 px-7 rounded-[10px] bg-primary hover:bg-primary-hover text-white text-sm sm:text-base font-semibold inline-flex items-center justify-center transition-colors no-underline"
        >
            Перейти в каталог
        </a>
    </div>
</div>
@endsection
