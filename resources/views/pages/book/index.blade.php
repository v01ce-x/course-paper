@extends('layouts.app', ['title' => 'Все книги - Кратко Читай'])

@section('content')
<div class="flex flex-col md:flex-row gap-6 md:gap-10 items-start">
    {{-- Левая колонка с фильтрами --}}
    @include('components.catalog-filters')

    {{-- Правая колонка с каталогом --}}
    <div class="flex-1 min-w-0 w-full">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-6 gap-4 lg:gap-5">
            <div class="flex gap-5 sm:gap-6 overflow-x-auto pb-1 lg:pb-0">
                @php
                    $currentTab = request('tab', 'all')
                @endphp
                <a href="{{ route('home', ['tab' => 'all']) }}"
                    @class([
                        "text-[15px] pb-1 cursor-pointer font-medium whitespace-nowrap shrink-0",
                        "relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-primary after:rounded-sm font-semibold text-black dark:text-white" => $currentTab === 'all',
                        "text-neutral-500 dark:text-neutral-400 hover:text-[#0A2843] dark:hover:text-white" => !($currentTab === 'all')
                    ])>
                    Все
                </a>
                <a href="{{ route('home', ['tab' => 'popular']) }}"
                    @class([
                        "text-[15px] pb-1 cursor-pointer font-medium whitespace-nowrap shrink-0",
                        "relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-primary after:rounded-sm font-semibold text-black dark:text-white" => $currentTab === 'popular',
                        "text-neutral-500 dark:text-neutral-400 hover:text-[#0A2843] dark:hover:text-white" => !($currentTab === 'popular')
                    ])>
                    Популярные
                </a>
                <a href="{{ route('home', ['tab' => 'new']) }}"
                    @class([
                        "text-[15px] pb-1 cursor-pointer font-medium whitespace-nowrap shrink-0",
                        "relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-primary after:rounded-sm font-semibold text-black dark:text-white" => $currentTab === 'new',
                        "text-neutral-500 dark:text-neutral-400 hover:text-[#0A2843] dark:hover:text-white" => !($currentTab === 'new')
                    ])>
                    Новинки
                </a>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 w-full lg:w-auto">
                <x-ui.sort-dropdown />

                <form action="{{ route('home') }}" class="flex items-center gap-2 w-full sm:w-auto min-w-0">
                    @if(request('tab'))
                        <input type="hidden" name="tab" value="{{ request('tab') }}">
                    @endif

                    @if(request('filters'))
                        <input type="hidden" name="filters" value="{{ request('filters') }}">
                    @endif

                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                    <div class="flex items-center px-3.5 py-2 border border-gray-200 dark:border-neutral-700 rounded-[10px] bg-white dark:bg-[#161926] flex-1 min-w-0 sm:w-64 md:w-70 transition-colors">
                        <input type="text" name="search" value="{{ request('search') }}" class="border-none outline-none w-full min-w-0 text-[13px] text-neutral-900 dark:text-neutral-100 placeholder:text-gray-400 dark:placeholder:text-neutral-500 bg-transparent" placeholder="Введите название книги">
                        <img src="{{ asset('icons/search_icon.svg') }}" alt="" class="w-4 h-4 shrink-0 opacity-60 dark:invert">
                    </div>

                    <button class="px-4 py-2 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-[13px] font-medium flex items-center justify-center transition-colors cursor-pointer whitespace-nowrap shrink-0">
                        Найти
                    </button>
                </form>
            </div>
        </div>

        <h1 class="text-xl sm:text-2xl font-bold text-black dark:text-white mb-5 sm:mb-6">Все книги</h1>

        <div class="grid grid-cols-2 sm:grid-cols-[repeat(auto-fill,minmax(175px,1fr))] gap-4 sm:gap-x-6 sm:gap-y-9">
            @foreach ($books as $book)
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
    </div>
</div>
@endsection
