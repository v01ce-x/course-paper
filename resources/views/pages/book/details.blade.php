@extends('layouts.app', ['title' => 'Спецназ - Информация о книге'])

@section('content')
<div class="max-w-240 mx-auto my-5 bg-white rounded-[20px] shadow-[0_2px_8px_rgba(0,0,0,0.05)] p-6 md:p-10 relative">
    <div class="flex flex-col md:flex-row gap-8 md:gap-12 items-center md:items-start text-center md:text-left">
        <div class="w-full max-w-[320px] md:w-[320px] shrink-0 rounded-[10px] overflow-hidden shadow-[0_10px_25px_rgba(0,0,0,0.15)]">
            <img src="{{ asset($book->img) }}" alt="{{ $book->title }}" class="w-full h-110 object-cover block">
        </div>

        <div class="flex-1 flex flex-col gap-5">
            <h1 class="text-3xl md:text-4xl font-bold text-black leading-tight">{{ $book->title }}</h1>

            <p class="text-base leading-relaxed text-[#333333]">
                {{ $book->description }}
            </p>

            <div class="w-full flex flex-wrap gap-4 mt-2 justify-center md:justify-start">
                <form action="{{ route('favourites.post', $book->id) }}" method="POST">
                    @csrf

                    <button class="h-12.5 px-7 rounded-[10px] text-base font-semibold border border-primary text-primary hover:bg-primary-light transition-colors inline-flex items-center justify-center cursor-pointer">
                        {{ in_array($book->id, $userBookFavouritesIds) ? 'Из избранного' : 'В избранное' }}
                    </button>
                </form>
                <a href="{{ route('book.degree-detail', $book->id) }}" class="h-12.5 px-7 rounded-[10px] text-base font-semibold bg-primary text-white hover:bg-primary-hover transition-colors inline-flex items-center justify-center cursor-pointer no-underline">
                    Читать
                </a>
            </div>

            <a href="{{ route('reviews', $book->id) }}" class="w-full h-12.5 border border-gray-200 rounded-[10px] flex items-center justify-center text-[15px] font-medium text-[#555555] bg-[#FAFAFA] hover:bg-[#F0F0F0] mt-2 transition-colors mx-auto md:mx-0 no-underline">
                Отзывы
            </a>

            @if(in_array($book->id, $userBookReadIds))
                <span class="flex-1 sm:flex-initial text-center px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold shadow-sm">Эта книга была прочитана Вами</span>
            @endif
        </div>
    </div>
</div>
@endsection
