@extends('layouts.app', ['title' => 'Спецназ - Информация о книге'])

@section('content')
<div class="max-w-240 mx-auto my-2 sm:my-5 bg-white dark:bg-[#161926] border border-gray-200/80 dark:border-neutral-800 rounded-[20px] shadow-[0_2px_8px_rgba(0,0,0,0.05)] p-5 sm:p-6 md:p-10 relative transition-colors">
    <div class="flex flex-col md:flex-row gap-6 sm:gap-8 md:gap-12 items-center md:items-start text-center md:text-left">
        <div class="w-full max-w-[260px] sm:max-w-[320px] md:w-[320px] shrink-0 rounded-[10px] overflow-hidden shadow-[0_10px_25px_rgba(0,0,0,0.15)]">
            <img src="{{ asset($book->img) }}" alt="{{ $book->title }}" class="w-full aspect-[320/440] sm:aspect-auto sm:h-110 object-cover block">
        </div>

        <div class="flex-1 min-w-0 w-full flex flex-col gap-4 sm:gap-5">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-black dark:text-white leading-tight break-words">{{ $book->title }}</h1>

            <p class="text-sm sm:text-base leading-relaxed text-[#333333] dark:text-neutral-300 break-words">
                {{ $book->description }}
            </p>

            <div class="w-full flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4 mt-2 justify-center md:justify-start">
                <form action="{{ route('favourites.post', $book->id) }}" method="POST" class="w-full sm:w-auto">
                    @csrf

                    <button class="w-full sm:w-auto h-12 sm:h-12.5 px-6 sm:px-7 rounded-[10px] text-sm sm:text-base font-semibold border border-primary text-primary dark:text-[#A99BFF] hover:bg-primary-light dark:hover:bg-primary/20 transition-colors inline-flex items-center justify-center cursor-pointer">
                        {{ in_array($book->id, $userBookFavouritesIds) ? 'Из избранного' : 'В избранное' }}
                    </button>
                </form>
                <a href="{{ route('book.degree-detail', $book->id) }}" class="w-full sm:w-auto h-12 sm:h-12.5 px-6 sm:px-7 rounded-[10px] text-sm sm:text-base font-semibold bg-primary text-white hover:bg-primary-hover transition-colors inline-flex items-center justify-center cursor-pointer no-underline">
                    Читать
                </a>
            </div>

            <a href="{{ route('reviews', $book->id) }}" class="w-full h-12 sm:h-12.5 border border-gray-200 dark:border-neutral-700 rounded-[10px] flex items-center justify-center text-[15px] font-medium text-[#555555] dark:text-neutral-200 bg-[#FAFAFA] dark:bg-neutral-800/70 hover:bg-[#F0F0F0] dark:hover:bg-neutral-800 mt-1 sm:mt-2 transition-colors mx-auto md:mx-0 no-underline">
                Отзывы
            </a>

            @if(in_array($book->id, $userBookReadIds))
                <span class="w-full md:w-fit text-center px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold shadow-sm">Эта книга была прочитана Вами</span>
            @endif
        </div>
    </div>
</div>
@endsection
