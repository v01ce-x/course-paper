@props([
    'id' => 1,
    'title' => 'Спецназ',
    'genres' => 'Боевик, Приключения',
    'image' => asset('images/figma/img_2.png'),
    'isFavourite' => false,
    'bookUrl' => '#',
])

<article class="flex flex-col relative transition-all duration-200 hover:-translate-y-1">
    <div
        class="w-full h-62.5 rounded-[10px] overflow-hidden bg-[#F0EFF8] relative mb-3 shadow-[0_4px_12px_rgba(0,0,0,0.06)]">
        <a href="{{ $bookUrl }}" class="block w-full h-full">
            <img src="{{ asset($image) }}" alt="{{ $title }}" class="w-full h-full object-cover block">
        </a>
        <form action="{{ route('favourites.post', $id) }}" method="POST">
            @csrf

            <button class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-white/85 backdrop-blur-xs flex items-center justify-center cursor-pointer transition-all duration-200 hover:bg-white hover:scale-110">
                <svg width="16" height="16" viewBox="0 0 24 23"
                     xmlns="http://www.w3.org/2000/svg" @class(['fill-primary' => $isFavourite, 'fill-none' => !$isFavourite])>
                    <path
                        d="M11.9962 22.3795C7.73543 18.4616 -1.7697 11.0177 1.18013 4.74909C3.69528 -0.59577 9.04647 -0.344147 11.9963 3.18195"
                        stroke-width="1.2408" stroke-linecap="round" stroke="#494949"/>
                    <path
                        d="M11.9964 22.3795C16.2572 18.4616 25.7623 11.0177 22.8125 4.74909C20.2973 -0.595771 14.9461 -0.344147 11.9963 3.18195"
                        stroke-width="1.2408" stroke-linecap="round" stroke="#494949"/>
                </svg>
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
           class="text-[15px] font-semibold text-[#0A2843] truncate hover:text-primary transition-colors">{{ $title }}</a>
        <span class="text-xs text-neutral-500 truncate">{{ $book->genre?->genre }}</span>

        <div class="flex items-center gap-0.5 mt-1">
            @for ($i = 0; $i < $avgRating; $i++)
                <img src="{{ asset('images/figma/star_icon.svg') }}" alt="★" class="w-3.5 h-3.5">
            @endfor
        </div>
    </div>
</article>
