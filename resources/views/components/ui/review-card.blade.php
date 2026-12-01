<div class="bg-white border border-gray-200 rounded-[20px] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)] flex flex-col gap-4">
    <div class="flex gap-0.5">
        @for ($i = 0; $i < $rating; $i++)
            <img src="{{ asset('images/figma/star_icon.svg') }}" alt="★" class="w-5 h-5">
        @endfor
    </div>

    <p class="text-sm leading-relaxed text-gray-600">
        {{ $text }}
    </p>

    <span class="text-xs text-gray-400">{{ $date }}</span>
</div>
