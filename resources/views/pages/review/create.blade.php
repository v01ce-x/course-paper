@extends('layouts.app', ['title' => isset($book) ? "Оставить отзыв: {$book->title} - Кратко Читай" : 'Оставить отзыв - Кратко Читай'])

@section('content')
@php
    $bakeUrl = '/books/' . $book_id;
    $selectedRating = (int) old('rating', 5);
    $ratingLabels = [
        1 => '1 из 5 — Ужасно',
        2 => '2 из 5 — Плохо',
        3 => '3 из 5 — Нормально',
        4 => '4 из 5 — Хорошо',
        5 => '5 из 5 — Отлично',
    ];


@endphp

<div class="w-full max-w-145 mx-auto my-2 sm:my-6">
    <a href="{{ $bakeUrl }}" class="inline-flex items-center gap-2 text-sm font-medium text-neutral-600 dark:text-neutral-400 hover:text-primary dark:hover:text-[#A99BFF] transition-colors group mb-4 sm:mb-5">
        <x-ui.icon name="arrow_left" class="w-4 h-4 transition group-hover:-translate-x-1" />
        <span>Назад к книге</span>
    </a>

    <div class="bg-white dark:bg-[#161926] rounded-[20px] p-5 sm:p-10 shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-200 dark:border-neutral-800 transition-colors">
        <div class="text-center mb-6 sm:mb-7">
            <span class="inline-block px-3 py-1 bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-full text-xs font-semibold mb-3">
                Новый отзыв
            </span>
            <h2 class="text-xl sm:text-2xl font-bold text-black dark:text-white">Оставить отзыв о книге</h2>
            <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1.5">Поделитесь впечатлениями о кратком пересказе с другими читателями</p>
        </div>

        <form class="flex flex-col gap-5" action="{{ route('review.create', $book_id) }}" method="POST">
            @csrf

            {{-- Поле rating --}}
            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <span class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Оценка книги</span>
                    <span id="rating-label" class="text-xs font-medium text-neutral-500 dark:text-neutral-400">
                        {{ $ratingLabels[$selectedRating] ?? 'Выберите оценку' }}
                    </span>
                </div>

                <div class="flex items-center justify-between p-3.5 border border-gray-200 dark:border-neutral-700 rounded-[10px] bg-[#FAFAFA] dark:bg-neutral-900/70">
                    <div class="star-rating flex flex-row-reverse items-center justify-end gap-2" role="radiogroup">
                        @for ($star = 5; $star >= 1; $star--)
                            <input
                                type="radio"
                                id="rating-{{ $star }}"
                                name="rating"
                                value="{{ $star }}"
                                class="peer sr-only"
                                {{ $selectedRating === $star ? 'checked' : '' }}
                                required
                            >
                            <label
                                for="rating-{{ $star }}"
                                data-label="{{ $ratingLabels[$star] }}"
                                title="{{ $ratingLabels[$star] }}"
                                class="cursor-pointer transition-transform hover:scale-110 text-gray-300 dark:text-neutral-600"
                            >
                                <x-ui.icon name="star_rating" class="w-6 h-6" />
                            </label>
                        @endfor
                    </div>
                </div>
                @error('rating')
                    <span class="text-xs text-red-500">{{ $message->rating }}</span>
                @enderror
            </div>

            {{-- Поле text --}}
            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between gap-2">
                    <label for="text" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Текст отзыва</label>
                    <span id="text-counter" class="text-xs text-neutral-500 dark:text-neutral-400">{{ mb_strlen(old('text', '')) }} / 255</span>
                </div>
                <textarea
                    id="text"
                    name="text"
                    rows="5"
                    maxlength="255"
                    value="{{ old('text') }}"
                    required
                    placeholder="Напишите, чем понравилась или не понравилась книга и её краткое содержание..."
                    class="w-full p-4 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70 resize-y leading-relaxed"
                >{{ old('text') }}</textarea>
                @error('text')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror
            </div>

            @auth
                <div class="flex items-center justify-between flex-wrap gap-2 px-4 py-3 rounded-[10px] bg-[#FAFAFA] dark:bg-neutral-900/70 border border-gray-200 dark:border-neutral-700 text-xs text-neutral-500 dark:text-neutral-400">
                    <span>Автор отзыва</span>
                    <span class="font-semibold text-[#0A2843] dark:text-neutral-200 break-words">{{ Auth::user()->FIO }}</span>
                </div>
            @endauth

            <div class="flex flex-col sm:flex-row gap-3 mt-2">
                <a href="{{ $bakeUrl }}" class="w-full sm:w-1/3 h-12 sm:h-13.5 border border-gray-200 dark:border-neutral-700 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800 text-[#0A2843] dark:text-neutral-200 rounded-[10px] text-sm font-semibold inline-flex items-center justify-center transition-colors">
                    Отмена
                </a>
                <button class="w-full sm:w-2/3 h-12 sm:h-13.5 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-base font-semibold cursor-pointer transition-colors">
                    Опубликовать отзыв
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ratingInputs = document.querySelectorAll('.star-rating input[name="rating"]');
        const ratingLabel = document.getElementById('rating-label');
        const textInput = document.getElementById('text');
        const textCounter = document.getElementById('text-counter');

        ratingInputs.forEach((input) => {
            input.addEventListener('change', () => {
                const label = document.querySelector(`label[for="${input.id}"]`);
                if (label && ratingLabel) {
                    ratingLabel.textContent = label.dataset.label || '';
                }
            });
        });

        if (textInput && textCounter) {
            const updateCounter = () => {
                textCounter.textContent = `${textInput.value.length} / 255`;
            };
            textInput.addEventListener('input', updateCounter);
            updateCounter();
        }
    });
</script>
@endsection
