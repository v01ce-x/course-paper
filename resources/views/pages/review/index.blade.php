@extends('layouts.app', ['title' => 'Отзывы читателей - Кратко Читай'])

@section('content')
<div class="max-w-275 mx-auto my-2 sm:my-5">
    <h1 class="text-2xl sm:text-[32px] font-bold text-primary dark:text-[#A99BFF] text-center">Отзывы читателей</h1>
    <p class="text-sm sm:text-[15px] text-neutral-500 dark:text-neutral-400 text-center mb-6 sm:mb-10 break-words">о книге «{{ $bookTitle }}»</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">

        @foreach ($reviews as $review)
            <x-ui.review-card
               :date="$review['created_at']->format('d.m.Y H:i')"
               :rating="$review['rating']"
               :text="$review['text']"
            />
        @endforeach
    </div>
</div>
@endsection
