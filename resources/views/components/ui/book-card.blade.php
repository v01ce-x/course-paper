@props([
    'id' => 1,
    'title' => 'Спецназ',
    'genres' => 'Боевик, Приключения',
    'image' => 'images/books/img_2.png',
    'isFavourite' => false,
    'bookUrl' => '#',
])

<article class="flex flex-col min-w-0 relative transition-all duration-200 hover:-translate-y-1">
    <div
        class="w-full aspect-[3/4] sm:aspect-auto sm:h-62.5 rounded-[10px] overflow-hidden bg-[#F0EFF8] dark:bg-[#1E2235] relative mb-2.5 sm:mb-3 shadow-[0_4px_12px_rgba(0,0,0,0.06)] dark:shadow-[0_4px_12px_rgba(0,0,0,0.3)]">
        <a href="{{ $bookUrl }}" class="block w-full h-full">
            <img src="{{ asset($image) }}" alt="{{ $title }}" class="w-full h-full object-cover block">
        </a>
        <form action="{{ route('favourites.post', $id) }}" method="POST">
            @csrf

            <button class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-white/85 dark:bg-neutral-900/80 backdrop-blur-xs flex items-center justify-center cursor-pointer transition-all duration-200 hover:bg-white dark:hover:bg-neutral-900 hover:scale-110">
                <x-ui.icon name="book_heart" width="16" height="16" @class(['fill-primary' => $isFavourite, 'fill-none' => !$isFavourite]) />
            </button>
        </form>
    </div>

    @php
        use App\Models\Book;

        $book = Book::findOrFail($id);
        $avgRating = $book->reviews()->avg('rating');
    @endphp

    <div class="flex flex-col gap-1">
        <a href="{{ $bookUrl }}"
           class="text-[15px] font-semibold text-[#0A2843] dark:text-neutral-100 truncate hover:text-primary dark:hover:text-[#A99BFF] transition-colors">{{ $title }}</a>
        <span class="text-xs text-neutral-500 dark:text-neutral-400 truncate">{{ $book->genre?->genre }}</span>

        <div class="flex items-center gap-0.5 mt-1">
            @for ($i = 0; $i < $avgRating; $i++)
                <img src="{{ asset('icons/star_icon.svg') }}" alt="Рейтинг" class="w-3.5 h-3.5">
            @endfor
        </div>
    </div>
</article>
