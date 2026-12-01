@extends('layouts.app', ['title' => 'Все книги - Кратко Читай'])

@section('content')
<div class="flex flex-col md:flex-row gap-10 items-start">
    {{-- Левая колонка с фильтрами --}}
    @include('components.catalog-filters')

    {{-- Правая колонка с каталогом --}}
    <div class="flex-1 min-w-0 w-full">
        <div class="flex justify-between items-center mb-6 gap-5 flex-wrap">
            <div class="flex gap-6">
                @php
                    $currentTab = request('tab', 'all')
                @endphp
                <a href="{{ route('home', ['tab' => 'all']) }}"
                    @class([
                        "text-[15px] pb-1 cursor-pointer font-medium",
                        "relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-primary after:rounded-sm font-semibold" => $currentTab === 'all',
                        "text-neutral-500 hover:text-[#0A2843]" => !($currentTab === 'all')
                    ])>
                    Все
                </a>
                <a href="{{ route('home', ['tab' => 'popular']) }}"
                    @class([
                        "text-[15px] pb-1 cursor-pointer font-medium",
                        "relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-primary after:rounded-sm font-semibold" => $currentTab === 'popular',
                        "text-neutral-500 hover:text-[#0A2843]" => !($currentTab === 'popular')
                    ])>
                    Популярные
                </a>
                <a href="{{ route('home', ['tab' => 'new']) }}"
                    @class([
                        "text-[15px] pb-1 cursor-pointer font-medium",
                        "relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-primary after:rounded-sm font-semibold" => $currentTab === 'new',
                        "text-neutral-500 hover:text-[#0A2843]" => !($currentTab === 'new')
                    ])>
                    Новинки
                </a>
            </div>

            <div class="flex items-center gap-4 flex-wrap sm:flex-nowrap">
                <x-ui.sort-dropdown />

                <form action="{{ route('home') }}" class="flex items-center gap-2 w-full sm:w-auto">
                    @if(request('tab'))
                        <input type="hidden" name="tab" value="{{ request('tab') }}">
                    @endif

                    @if(request('filters'))
                        <input type="hidden" name="filters" value="{{ request('filters') }}">
                    @endif

                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                    <div class="flex items-center px-3.5 py-2 border border-gray-200 rounded-[10px] bg-white w-full sm:w-70 transition-colors">
                        <input type="text" name="search" value="{{ request('search') }}" class="border-none outline-none w-full text-[13px] placeholder:text-gray-400 bg-transparent" placeholder="Введите название или описание">
                        <img src="{{ asset('images/figma/search_icon.svg') }}" alt="" class="w-4 h-4 opacity-60">
                    </div>

                    <button class="px-4 py-2 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-[13px] font-medium flex items-center justify-center transition-colors cursor-pointer whitespace-nowrap">
                        Найти
                    </button>
                </form>
            </div>
        </div>

        <h1 class="text-2xl font-bold text-black mb-6">Все книги</h1>

        <div class="grid grid-cols-[repeat(auto-fill,minmax(180px,1fr))] gap-x-6 gap-y-9">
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
