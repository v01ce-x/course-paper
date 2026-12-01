@extends('layouts.app', ['title' => 'Книги, которые читаю - Кратко Читай'])

@section('content')
<div class="flex justify-between items-center gap-5 flex-wrap">
    <h1 class="text-2xl font-bold text-black mb-0">Книги, которые читаю</h1>

    <x-ui.sort-dropdown />
</div>

<div class="grid grid-cols-[repeat(auto-fill,minmax(180px,1fr))] gap-x-6 gap-y-9 mt-8">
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
