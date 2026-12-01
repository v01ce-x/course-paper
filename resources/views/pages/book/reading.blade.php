@extends('layouts.app', ['title' => 'Краткое содержание - Тайна леса', 'mainClass' => 'container-custom py-8 pb-20'])

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Верхняя панель навигации / действий --}}
    <a href="{{ route('book.show', $id) }}" class="inline-flex items-center gap-2 text-sm font-medium text-neutral-600 hover:text-primary transition-colors group">
        <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Назад к книге
    </a>

    {{-- Карточка документа / книги единым свитком --}}
    <article class="bg-white rounded-3xl shadow-[0_10px_40px_rgba(110,91,208,0.08)] border border-[#E9E6FA] overflow-hidden">
        {{-- Декоративная плашка-шапка книги --}}
        <div class="relativebg-linear-to-r from-primary-light via-[#F8F7FF] to-primary-light px-8 sm:px-14 py-10 border-b border-[#ECE8FF]">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="inline-block text-xs font-semibold uppercase tracking-wider text-primary bg-primary/10 px-3 py-1 rounded-full mb-3">
                        Краткое содержание
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold text-neutral-900 tracking-tight">
                        {{ $book->title }}
                    </h1>
                </div>
            </div>
        </div>

        {{-- Текстовая область для непрерывного комфортного чтения --}}
        <div class="px-8 sm:px-14 md:px-20 py-10 sm:py-14 text-neutral-800 text-[17px] sm:text-[18px] leading-[1.9] space-y-6">
            <p class="first-letter:text-4xl first-letter:font-bold first-letter:text-primary first-letter:mr-2 first-letter:float-left">
                {{ $content->text }}
            </p>

            {{-- Декоративный разделитель в конце текста --}}
            <div class="pt-8 flex items-center justify-center gap-2 text-primary/40">
                <span class="inline-block w-8 h-px bg-primary/20"></span>
                <span>✦</span>
                <span class="inline-block w-8 h-px bg-primary/20"></span>
            </div>
        </div>

        {{-- Нижний блок действий после прочтения --}}
        <div class="bg-primary-light/50 border-t border-[#ECE8FF] px-8 sm:px-14 py-6 flex flex-col sm:flex-row items-center justify-end gap-4">
            <a href="{{ route('review.create.modal', $book->id) }}" class="flex-1 sm:flex-initial text-center px-5 py-2.5 rounded-xl border border-primary/30 text-primary text-sm font-semibold hover:bg-primary/5 transition-colors">
                Оставить отзыв
            </a>
            <a href="{{ route('home') }}" class="flex-1 sm:flex-initial text-center px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-hover shadow-sm transition-all hover:shadow-md">
                В каталог
            </a>
            @auth
                @if(!in_array($book->id, $userBookIds))
                    <form action="{{ route('book.read.post', $book->id) }}" method="POST">
                        @csrf

                        <button class="flex-1 sm:flex-initial text-center px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-hover shadow-sm transition-all hover:shadow-md">
                            {{ 'Отметить как прочитано' }}
                        </button>
                    </form>
                @endif
            @endauth
        </div>
    </article>
</div>
@endsection
