@extends('layouts.app', ['title' => 'Избранное - Кратко Читай'])

@section('content')
<div class="flex justify-between items-center gap-5 flex-wrap">
    <h1 class="text-2xl font-bold text-black mb-0">Избранные книги</h1>

    <x-ui.sort-dropdown />
</div>

<div class="grid grid-cols-[repeat(auto-fill,minmax(180px,1fr))] gap-x-6 gap-y-9 mt-8">
    @foreach ($favouriteBooks as $book)
        <x-ui.book-card
            :id="$book['id']"
            :title="$book['title']"
            :genres="$book['genres']"
            :image="$book['img']"
            :isFavourite="true"
            :book-url="route('book.show', $book['id'])"
        />
    @endforeach
</div>

<x-ui.pagination :total="$totalPages" :current="$currentPage" />
@endsection
