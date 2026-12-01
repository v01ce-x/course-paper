@extends('layouts.app', ['title' => 'Степень подробности', 'mainClass' => 'container-full py-8 pb-20'])

@section('content')
<div class="max-w-285 mx-auto relative">
    {{-- Фон книги --}}
    <article class="bg-white rounded-3xl shadow-[0_10px_40px_rgba(110,91,208,0.08)] border border-[#E9E6FA] overflow-hidden">
        {{-- Декоративная плашка-шапка книги --}}
        <div class="relativebg-linear-to-r from-primary-light via-[#F8F7FF] to-primary-light px-8 sm:px-14 py-10 border-b border-[#ECE8FF]">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="inline-block text-xs font-semibold uppercase tracking-wider text-primary bg-primary/10 px-3 py-1 rounded-full mb-3">
                        Краткое содержание
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold text-neutral-900 tracking-tight">
                        Тайна леса
                    </h1>
                </div>

                <div class="flex items-center gap-4 text-xs sm:text-sm text-neutral-500 shrink-0">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        ~ 3 мин чтения
                    </span>
                    <span class="w-1 h-1 rounded-full bg-neutral-300"></span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Полная выжимка
                    </span>
                </div>
            </div>
        </div>

        {{-- Текстовая область для непрерывного комфортного чтения --}}
        <div class="px-8 sm:px-14 md:px-20 py-10 sm:py-14 text-neutral-800 text-[17px] sm:text-[18px] leading-[1.9] space-y-6">
            <p class="first-letter:text-4xl first-letter:font-bold first-letter:text-primary first-letter:mr-2 first-letter:float-left">
                {{ $bookContent->text }}
            </p>

            {{-- Декоративный разделитель в конце текста --}}
            <div class="pt-8 flex items-center justify-center gap-2 text-primary/40">
                <span class="inline-block w-8 h-px bg-primary/20"></span>
                <span>✦</span>
                <span class="inline-block w-8 h-px bg-primary/20"></span>
            </div>
        </div>
    </article>

    {{-- Модальное окно выбора степени подробности из макета Figma --}}
    <div class="absolute inset-0 bg-white/70 backdrop-blur-[5px] flex items-center justify-center z-20 p-4">
        <div class="bg-white rounded-[20px] p-8 sm:p-10 shadow-[0_10px_30px_rgba(0,0,0,0.12)] border border-primary-badge text-center max-w-110 w-full">
            <h2 class="text-[22px] font-bold mb-7 text-[#0A2843]">Степень подробности</h2>

            <div class="flex flex-col gap-4">
                <a href="{{ route('book.read', [$id, 'degreeDetail' => 'Краткая']) }}" class="flex items-center justify-center gap-2.5 p-3.5 rounded-[10px] border border-gray-200 text-base font-medium text-[#0A2843] bg-white hover:bg-primary hover:text-white hover:border-primary transition-colors">
                    <span>краткая</span>
                </a>
                <a href="{{ route('book.read', [$id, 'degreeDetail' => 'Стандартная']) }}" class="flex items-center justify-center gap-2.5 p-3.5 rounded-[10px] border border-gray-200 text-base font-medium text-[#0A2843] bg-white hover:bg-primary hover:text-white hover:border-primary transition-colors">
                    <span>стандартная</span>
                </a>
                <a href="{{ route('book.read', [$id, 'degreeDetail' => 'Расширенная']) }}" class="flex items-center justify-center gap-2.5 p-3.5 rounded-[10px] border border-gray-200 text-base font-medium text-[#0A2843] bg-white hover:bg-primary hover:text-white hover:border-primary transition-colors">
                    <span>расширенная</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
