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

<div class="w-full max-w-145 mx-auto my-6">
    <a href="{{ $bakeUrl }}" class="inline-flex items-center gap-2 text-sm font-medium text-neutral-600 hover:text-primary transition-colors group mb-5">
        <svg class="w-4 h-4 transition group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        <span>Назад к книге</span>
    </a>

    <div class="bg-white rounded-[20px] p-8 sm:p-10 shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-200">
        <div class="text-center mb-7">
            <span class="inline-block px-3 py-1 bg-primary-light text-primary rounded-full text-xs font-semibold mb-3">
                Новый отзыв
            </span>
            <h2 class="text-2xl font-bold text-black">Оставить отзыв о книге</h2>
            <p class="text-sm text-neutral-500 mt-1.5">Поделитесь впечатлениями о кратком пересказе с другими читателями</p>
        </div>

        <form class="flex flex-col gap-5" action="{{ route('review.create', $book_id) }}" method="POST">
            @csrf

            {{-- Поле rating --}}
            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-medium text-[#0A2843]">Оценка книги</span>
                    <span id="rating-label" class="text-xs font-medium text-neutral-500">
                        {{ $ratingLabels[$selectedRating] ?? 'Выберите оценку' }}
                    </span>
                </div>

                <div class="flex items-center justify-between p-3.5 border border-gray-200 rounded-[10px] bg-[#FAFAFA]">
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
                                class="cursor-pointer transition-transform hover:scale-110 text-gray-300"
                            >
                                <svg class="w-6 h-6" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.1326 2.35431C9.6436 1.46556 8.3566 1.46556 7.86685 2.35431C7.22281 3.5246 6.69191 4.75367 6.28135 6.02481C6.26199 6.07454 6.22793 6.11719 6.18371 6.14707C6.13949 6.17695 6.08721 6.19264 6.03385 6.19206C4.93357 6.22065 3.83688 6.32995 2.7526 6.51906C1.74985 6.69381 1.3081 7.89681 2.0701 8.64156C2.1661 8.73556 2.2631 8.82906 2.3611 8.92206C3.09521 9.61718 3.8725 10.2652 4.68835 10.8623C4.72541 10.8869 4.75349 10.9229 4.76837 10.9648C4.78324 11.0067 4.78411 11.0523 4.77085 11.0948C4.35898 12.3306 4.06467 13.6025 3.89185 14.8936C3.74935 15.9616 4.88035 16.6171 5.7631 16.1641C6.83476 15.6148 7.85946 14.9784 8.82685 14.2613C8.87751 14.2255 8.93804 14.2062 9.0001 14.2062C9.06215 14.2062 9.12268 14.2255 9.17335 14.2613C10.1402 14.9793 11.1649 15.6157 12.2371 16.1641C13.1198 16.6171 14.2508 15.9616 14.1083 14.8936C13.9358 13.6025 13.6417 12.3306 13.2301 11.0948C13.2168 11.0523 13.2177 11.0067 13.2326 10.9648C13.2475 10.9229 13.2755 10.8869 13.3126 10.8623C14.237 10.1857 15.1117 9.44383 15.9301 8.64231C16.6921 7.89681 16.2503 6.69381 15.2476 6.51906C14.1631 6.32991 13.0661 6.22062 11.9656 6.19206C11.9124 6.19249 11.8602 6.17673 11.8162 6.14685C11.7721 6.11698 11.7382 6.07442 11.7188 6.02481C11.3096 4.75318 10.7779 3.52399 10.1326 2.35431Z" fill="currentColor"/>
                                </svg>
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
                    <label for="text" class="text-sm font-medium text-[#0A2843]">Текст отзыва</label>
                    <span id="text-counter" class="text-xs">{{ mb_strlen(old('text', '')) }} / 255</span>
                </div>
                <textarea
                    id="text"
                    name="text"
                    rows="5"
                    maxlength="255"
                    value="{{ old('text') }}"
                    required
                    placeholder="Напишите, чем понравилась или не понравилась книга и её краткое содержание..."
                    class="w-full p-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA] resize-y leading-relaxed"
                >{{ old('text') }}</textarea>
                @error('text')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror
            </div>

            @auth
                <div class="flex items-center justify-between px-4 py-3 rounded-[10px] bg-[#FAFAFA] border border-gray-200 text-xs text-neutral-500">
                    <span>Автор отзыва</span>
                    <span class="font-semibold text-[#0A2843]">{{ Auth::user()->FIO }}</span>
                </div>
            @endauth

            <div class="flex flex-col sm:flex-row gap-3 mt-2">
                <a href="" class="sm:w-1/3 h-13.5 border border-gray-200 hover:bg-[#F8F9FA] text-[#0A2843] rounded-[10px] text-sm font-semibold inline-flex items-center justify-center transition-colors">
                    Отмена
                </a>
                <button class="sm:w-2/3 h-13.5 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-base font-semibold cursor-pointer transition-colors">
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
