@extends('layouts.app', ['title' => 'Админ: Управление комментариями'])

@section('content')
    @php
        use App\Models\Review;
    @endphp
    <div class="max-w-295 mx-auto">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 sm:gap-5 mb-6 sm:mb-7">
            <div>
                <span class="inline-block px-2.5 py-1 bg-primary-badge dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-full text-xs font-semibold mb-2.5">Панель администратора</span>
                <h1 class="text-2xl sm:text-[26px] font-bold text-text-main dark:text-white mb-1">Управление отзывами</h1>
            </div>
            <div class="flex gap-3 items-center w-full sm:w-auto">
                <a href="{{ route('admin.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-[#161926] text-text-main dark:text-neutral-200 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800 hover:border-gray-300 transition-colors">
                    <x-ui.icon name="arrow_left" class="w-4 h-4" />
                    <span>В админ-панель</span>
                </a>
            </div>
        </div>

        {{-- Список существующих комментариев с возможностью удаления --}}
        <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-4 sm:p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)] transition-colors">
            <div class="flex justify-between items-center flex-wrap gap-2 mb-5 pb-3.5 border-b border-border-subtle dark:border-neutral-800">
                <h2 class="text-base sm:text-lg font-semibold text-text-main dark:text-white">Существующие комментарии</h2>
                <span class="text-[13px] text-gray-400 dark:text-neutral-500 font-medium">{{ $reviews->count() }} отзывов</span>
            </div>

            <div class="flex flex-col gap-3.5">
                @foreach ($reviews as $review)
                    <div class="p-3.5 sm:p-4 border rounded-[10px] flex flex-col gap-2.5 transition-colors {{ isset($comm['is_spam']) ? 'border-[#FFA8A8] dark:border-red-900/60 bg-[#FFF9F9] dark:bg-red-950/20' : 'border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-900/50' }}">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 sm:gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-text-main dark:text-white flex items-center flex-wrap gap-2 break-words">
                                        {{ $review->user->FIO }}
                                        @if(isset($review['is_spam']))
                                            <span class="inline-block px-2 py-0.5 bg-[#FEECEB] dark:bg-red-950/60 text-[#E03131] dark:text-red-400 rounded-[5px] text-xs font-medium">Спам / Жалоба</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-400 dark:text-neutral-500 break-words mt-0.5">
                                        Книга: <strong>{{ $review->book->title }}</strong> • {{ $review->created_at->translatedFormat('d F Y') }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex gap-0.5 shrink-0">
                                @for ($i = 0; $i < $review->rating; $i++)
                                    <img src="{{ asset('icons/star_icon.svg') }}" alt="Рейтинг" class="w-3.5 h-3.5">
                                @endfor
                            </div>
                        </div>

                        <p class="text-sm leading-relaxed text-gray-600 dark:text-neutral-300 break-words">
                            {{ $review->text }}
                        </p>

                        <form method="POST" action="{{ route('admin.reviews.delete', $review->id) }}" class="flex gap-2 justify-end border-t border-border-subtle dark:border-neutral-800 pt-2.5 mt-1">
                            <button class="w-full sm:w-auto inline-flex items-center justify-center px-3 py-2 sm:py-1.5 text-[13px] font-semibold rounded-[8px] sm:rounded-[5px] bg-accent-orange text-white hover:bg-[#D93815] transition-colors cursor-pointer">
                                Удалить комментарий
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
