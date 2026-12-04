@php
    use App\Models\Author;
    use App\Models\Genre;

    $activeFilterCount = count((array) request('author', [])) + count((array) request('genre', []));
@endphp

<aside class="w-full md:w-52 md:shrink-0 flex flex-col gap-4 md:gap-6">
    <div class="flex items-center justify-between md:block">
        <h3 class="text-xl sm:text-2xl font-bold text-text-main dark:text-white">Фильтры</h3>

        <button
            type="button"
            data-filters-toggle
            aria-expanded="false"
            class="md:hidden inline-flex items-center gap-2 px-3 py-1.5 rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-[#161926] text-[13px] font-medium text-text-main dark:text-neutral-200 cursor-pointer transition-colors"
        >
            <span>Фильтры</span>
            @if($activeFilterCount > 0)
                <span class="min-w-5 h-5 px-1.5 rounded-full bg-primary text-white text-[11px] font-semibold inline-flex items-center justify-center">
                    {{ $activeFilterCount }}
                </span>
            @endif
            <x-ui.icon name="chevron_down" data-filters-chevron class="w-3.5 h-3.5 text-gray-400 transition-transform duration-150" />
        </button>
    </div>

    <form action="{{ route('home') }}" data-filters-panel class="hidden md:flex flex-col gap-5 md:gap-6 p-4 md:p-0 rounded-2xl md:rounded-none border border-gray-200 dark:border-neutral-800 md:border-0 bg-white dark:bg-[#161926] md:bg-transparent md:dark:bg-transparent">
        @if(request('tab'))
            <input type="hidden" name="tab" value="{{ request('tab') }}">
        @endif

        @if(request('filters'))
            <input type="hidden" name="filters" value="{{ request('filters') }}">
        @endif

        @if(request('sort'))
            <input type="hidden" name="sort" value="{{ request('sort') }}">
        @endif

        @if(request('search'))
            <input type="hidden" name="search" value="{{ request('search') }}">
        @endif

        <!-- Авторы изданий -->
        <div class="flex flex-col gap-3">
            <h4 class="text-sm font-semibold text-text-main dark:text-neutral-200">Авторы изданий</h4>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:flex md:flex-col gap-2.5 md:gap-2 list-none p-0 m-0">
                @foreach(Author::all() as $author)
                    <label class="flex items-center gap-2 text-[13px] text-gray-700 dark:text-neutral-300 cursor-pointer hover:text-primary dark:hover:text-[#A99BFF] transition-colors min-w-0">
                        <input
                            type="checkbox"
                            name="author[]"
                            value="{{ $author->last_name }}"
                            @checked(in_array($author->last_name, (array) request('author', [])))
                            class="w-4 h-4 shrink-0 border border-gray-300 dark:border-neutral-600 rounded accent-primary cursor-pointer">
                        <span class="truncate">{{ $author->last_name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Жанр -->
        <div class="flex flex-col gap-3">
            <h4 class="text-sm font-semibold text-text-main dark:text-neutral-200">Жанр</h4>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:flex md:flex-col gap-2.5 md:gap-2 list-none p-0 m-0">
                @foreach(Genre::all() as $genre)
                    <label class="flex items-center gap-2 text-[13px] text-gray-700 dark:text-neutral-300 cursor-pointer hover:text-primary dark:hover:text-[#A99BFF] transition-colors min-w-0">
                        <input
                            type="checkbox"
                            name="genre[]"
                            value="{{ $genre->genre }}"
                            @checked(in_array($genre->genre, (array) request('genre', [])))
                            class="w-4 h-4 shrink-0 border border-gray-300 dark:border-neutral-600 rounded accent-primary cursor-pointer">
                        <span class="truncate">{{ $genre->genre }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <button class="w-full h-9.5 md:h-8.5 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-[13px] font-medium flex items-center justify-center transition-colors cursor-pointer">
            Фильтровать
        </button>
    </form>
</aside>
