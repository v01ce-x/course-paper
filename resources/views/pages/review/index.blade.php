@extends('layouts.app', ['title' => 'Отзывы читателей - Кратко Читай'])

@section('content')
<div class="max-w-275 mx-auto my-5">
    <h1 class="text-[32px] font-bold text-primary text-center">Отзывы читателей</h1>
    <p class="text-[15px] text-neutral-500 text-center mb-10">о книге «{{ $bookTitle }}»</p>

    <div class="grid grid-cols-[repeat(auto-fill,minmax(400px,1fr))] gap-6">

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
