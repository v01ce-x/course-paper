@extends('layouts.app', ['title' => 'Степень подробности', 'mainClass' => 'container-full py-5 pb-14 sm:py-8 sm:pb-20'])

@section('content')
<div class="max-w-285 mx-auto relative min-h-[460px] sm:min-h-[540px]">
    {{-- Фон книги --}}
    <article class="bg-white dark:bg-[#161926] rounded-2xl sm:rounded-3xl shadow-[0_10px_40px_rgba(110,91,208,0.08)] dark:shadow-[0_10px_40px_rgba(0,0,0,0.45)] border border-[#E9E6FA] dark:border-neutral-800 overflow-hidden transition-colors min-h-[460px] sm:min-h-[540px]">
        {{-- Декоративная плашка-шапка книги --}}
        <div class="relative bg-linear-to-r from-primary-light via-[#F8F7FF] to-primary-light dark:from-[#1E2136] dark:via-[#232740] dark:to-[#1E2136] px-5 sm:px-14 py-6 sm:py-10 border-b border-[#ECE8FF] dark:border-neutral-800">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="inline-block text-xs font-semibold uppercase tracking-wider text-primary dark:text-[#A99BFF] bg-primary/10 dark:bg-primary/20 px-3 py-1 rounded-full mb-3">
                        Краткое содержание
                    </span>
                    <h1 class="text-xl sm:text-3xl font-bold text-neutral-900 dark:text-white tracking-tight">
                        Тайна леса
                    </h1>
                </div>

                <div class="flex items-center flex-wrap gap-3 sm:gap-4 text-xs sm:text-sm text-neutral-500 dark:text-neutral-400 shrink-0">
                    <span class="inline-flex items-center gap-1.5">
                        <x-ui.icon name="clock" class="w-4 h-4 text-primary dark:text-[#A99BFF]" />
                        ~ 3 мин чтения
                    </span>
                    <span class="w-1 h-1 rounded-full bg-neutral-300 dark:bg-neutral-600"></span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-ui.icon name="document" class="w-4 h-4 text-primary dark:text-[#A99BFF]" />
                        Полная выжимка
                    </span>
                </div>
            </div>
        </div>

        {{-- Текстовая область для непрерывного комфортного чтения --}}
        <div class="px-5 sm:px-14 md:px-20 py-7 sm:py-14 text-neutral-800 dark:text-neutral-200 text-[16px] sm:text-[18px] leading-[1.8] sm:leading-[1.9] space-y-6">
            <p class="first-letter:text-3xl sm:first-letter:text-4xl first-letter:font-bold first-letter:text-primary dark:first-letter:text-[#A99BFF] first-letter:mr-2 first-letter:float-left">
                {{ $bookContent->text }}
            </p>

            {{-- Декоративный разделитель в конце текста --}}
            <div class="pt-6 sm:pt-8 flex items-center justify-center gap-2 text-primary/40">
                <span class="inline-block w-8 h-px bg-primary/20"></span>
                <x-ui.icon name="sparkle" class="w-3.5 h-3.5" />
                <span class="inline-block w-8 h-px bg-primary/20"></span>
            </div>
        </div>
    </article>

    {{-- Модальное окно выбора степени подробности из макета Figma --}}
    <div class="absolute inset-0 bg-white/70 dark:bg-[#0F111A]/80 backdrop-blur-[5px] flex items-center justify-center z-20 p-4 rounded-2xl sm:rounded-3xl">
        <div class="bg-white dark:bg-[#161926] rounded-[20px] p-6 sm:p-10 shadow-[0_10px_30px_rgba(0,0,0,0.12)] dark:shadow-[0_10px_30px_rgba(0,0,0,0.5)] border border-primary-badge dark:border-neutral-700 text-center max-w-110 w-full">
            <h2 class="text-xl sm:text-[22px] font-bold mb-5 sm:mb-7 text-[#0A2843] dark:text-white">Степень подробности</h2>

            <div class="flex flex-col gap-3 sm:gap-4">
                <a href="{{ route('book.read', [$id, 'degreeDetail' => 'Краткая']) }}" class="flex items-center justify-center gap-2.5 p-3 sm:p-3.5 rounded-[10px] border border-gray-200 dark:border-neutral-700 text-sm sm:text-base font-medium text-[#0A2843] dark:text-neutral-200 bg-white dark:bg-neutral-800/80 hover:bg-primary dark:hover:bg-primary hover:text-white hover:border-primary dark:hover:border-primary transition-colors">
                    <span>краткая</span>
                </a>
                <a href="{{ route('book.read', [$id, 'degreeDetail' => 'Стандартная']) }}" class="flex items-center justify-center gap-2.5 p-3 sm:p-3.5 rounded-[10px] border border-gray-200 dark:border-neutral-700 text-sm sm:text-base font-medium text-[#0A2843] dark:text-neutral-200 bg-white dark:bg-neutral-800/80 hover:bg-primary dark:hover:bg-primary hover:text-white hover:border-primary dark:hover:border-primary transition-colors">
                    <span>стандартная</span>
                </a>
                <a href="{{ route('book.read', [$id, 'degreeDetail' => 'Расширенная']) }}" class="flex items-center justify-center gap-2.5 p-3 sm:p-3.5 rounded-[10px] border border-gray-200 dark:border-neutral-700 text-sm sm:text-base font-medium text-[#0A2843] dark:text-neutral-200 bg-white dark:bg-neutral-800/80 hover:bg-primary dark:hover:bg-primary hover:text-white hover:border-primary dark:hover:border-primary transition-colors">
                    <span>расширенная</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
