@extends('layouts.app', ['title' => 'Книги, которые читаю - Кратко Читай'])

@section('content')
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
    <h1 class="text-xl sm:text-2xl font-bold text-black dark:text-white mb-0">Книги, которые прочитал</h1>

    <x-ui.sort-dropdown />
</div>

<div class="grid grid-cols-2 sm:grid-cols-[repeat(auto-fill,minmax(175px,1fr))] gap-4 sm:gap-x-6 sm:gap-y-9 mt-6 sm:mt-8">
    @foreach ($readBooks as $book)
        <x-ui.book-card
            :id="$book['id']"
            :title="$book['title']"
            :genres="$book['genres']"
            :image="$book['img']"
            :isFavourite="in_array($book['id'], $userBookIds)"
            :book-url="route('book.show', $book['id'])"
        />
    @endforeach
</div>

<x-ui.pagination :total="$totalPages" :current="$currentPage" />
@endsection
