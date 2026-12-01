<aside class="w-full max-w-52 flex flex-col gap-6">
    <h3 class="text-2xl font-bold text-text-main">Фильтры</h3>

    <form action="{{ route('home') }}" class="flex flex-col gap-6">
        @if(request('tab'))
            <input type="hidden" name="tab" value="{{ request('tab') }}">
        @endif

        @if(request('filters'))
            <input type="hidden" name="filters" value="{{ request('filters') }}">
        @endif

        @if(request('sort'))
            <input type="hidden" name="sort" value="{{ request('sort') }}">
        @endif

        <!-- Авторы изданий -->
        <div class="flex flex-col gap-3">
            <h4 class="text-sm font-semibold text-text-main">Авторы изданий</h4>
            <div class="flex flex-col gap-2 list-none p-0 m-0">
                @foreach(['Толстой', 'Пушкин', 'Лермонтов', 'Достоевский', 'Гоголь', 'Чехов'] as $author)
                    <label class="flex items-center gap-2 text-[13px] text-gray-700 cursor-pointer hover:text-primary transition-colors">
                        <input
                            type="checkbox"
                            name="author[]"
                            value="{{ $author }}"
                            @checked(in_array($author, (array) request('author', [])))
                            class="w-4 h-4 border border-gray-300 rounded accent-primary cursor-pointer">
                        <span>{{ $author }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Жанр -->
        <div class="flex flex-col gap-3">
            <h4 class="text-sm font-semibold text-text-main">Жанр</h4>

            <div class="flex flex-col gap-2 list-none p-0 m-0">
                @foreach(['Роман', 'Рассказ', 'Повесть', 'Стих', 'Научный', 'Учебный', 'Библиография', 'Справочный', 'Публицистика'] as $genre)
                    <label class="flex items-center gap-2 text-[13px] text-gray-700 cursor-pointer hover:text-primary transition-colors">
                        <input
                            type="checkbox"
                            name="genre[]"
                            value="{{ $genre }}"
                            @checked(in_array($genre, (array) request('genre', [])))
                            class="w-4 h-4 border border-gray-300 rounded accent-primary cursor-pointer">
                        <span>{{ $genre }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <button class="w-full h-8.5 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-[13px] font-medium flex items-center justify-center transition-colors cursor-pointer">
            Фильтровать
        </button>
    </form>
</aside>
