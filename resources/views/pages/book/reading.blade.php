@extends('layouts.app', ['title' => 'Краткое содержание - Тайна леса', 'mainClass' => 'container-custom py-8 pb-20'])

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Верхняя панель навигации / действий --}}
    <a href="{{ route('book.show', $id) }}" class="inline-flex items-center gap-2 text-sm font-medium text-neutral-600 dark:text-neutral-400 hover:text-primary dark:hover:text-[#A99BFF] transition-colors group mb-4">
        <x-ui.icon name="arrow_left" class="w-4 h-4 transition-transform group-hover:-translate-x-1" />
        Назад к книге
    </a>

    {{-- Карточка документа / книги единым свитком --}}
    <article class="bg-white dark:bg-[#161926] rounded-2xl sm:rounded-3xl shadow-[0_10px_40px_rgba(110,91,208,0.08)] dark:shadow-[0_10px_40px_rgba(0,0,0,0.45)] border border-[#E9E6FA] dark:border-neutral-800 overflow-hidden transition-colors">
        {{-- Декоративная плашка-шапка книги --}}
        <div class="relative bg-linear-to-r from-primary-light via-[#F8F7FF] to-primary-light dark:from-[#1E2136] dark:via-[#232740] dark:to-[#1E2136] px-5 sm:px-14 py-6 sm:py-10 border-b border-[#ECE8FF] dark:border-neutral-800">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0">
                    <span class="inline-block text-xs font-semibold uppercase tracking-wider text-primary dark:text-[#A99BFF] bg-primary/10 dark:bg-primary/20 px-3 py-1 rounded-full mb-3">
                        Краткое содержание
                    </span>
                    <h1 class="text-xl sm:text-3xl font-bold text-neutral-900 dark:text-white tracking-tight break-words">
                        {{ $book->title }}
                    </h1>
                </div>
            </div>
        </div>

        {{-- Текстовая область для непрерывного комфортного чтения --}}
        <div class="px-5 sm:px-14 md:px-20 py-7 sm:py-14 text-neutral-800 dark:text-neutral-200 text-[16px] sm:text-[18px] leading-[1.8] sm:leading-[1.9] space-y-6 break-words">
            <p class="first-letter:text-3xl sm:first-letter:text-4xl first-letter:font-bold first-letter:text-primary dark:first-letter:text-[#A99BFF] first-letter:mr-2 first-letter:float-left">
                {{ $content->text }}
            </p>

            {{-- Декоративный разделитель в конце текста --}}
            <div class="pt-6 sm:pt-8 flex items-center justify-center gap-2 text-primary/40">
                <span class="inline-block w-8 h-px bg-primary/20"></span>
                <x-ui.icon name="sparkle" class="w-3.5 h-3.5" />
                <span class="inline-block w-8 h-px bg-primary/20"></span>
            </div>
        </div>

        {{-- Нижний блок действий после прочтения --}}
        <div class="bg-primary-light/50 dark:bg-[#1B1F30] border-t border-[#ECE8FF] dark:border-neutral-800 px-5 sm:px-14 py-5 sm:py-6 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 sm:gap-4">
            <a href="{{ route('review.create.modal', $book->id) }}" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-xl border border-primary/30 dark:border-primary/50 text-primary dark:text-[#A99BFF] text-sm font-semibold hover:bg-primary/5 dark:hover:bg-primary/20 transition-colors">
                Оставить отзыв
            </a>
            <a href="{{ route('home') }}" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-hover shadow-sm transition-all hover:shadow-md">
                В каталог
            </a>
            @auth
                @if(!in_array($book->id, $userBookIds))
                    <form action="{{ route('book.read.post', $book->id) }}" method="POST" class="w-full sm:w-auto">
                        @csrf

                        <button class="w-full sm:w-auto text-center px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-hover shadow-sm transition-all hover:shadow-md cursor-pointer">
                            {{ 'Отметить как прочитано' }}
                        </button>
                    </form>
                @endif
            @endauth
        </div>
    </article>
</div>
@endsection
