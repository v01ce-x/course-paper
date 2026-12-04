<div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-5 sm:p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)] flex flex-col gap-3 sm:gap-4 transition-colors min-w-0">
    <div class="flex gap-0.5">
        @for ($i = 0; $i < $rating; $i++)
            <img src="{{ asset('icons/star_icon.svg') }}" alt="Рейтинг" class="w-4.5 h-4.5 sm:w-5 sm:h-5">
        @endfor
    </div>

    <p class="text-sm leading-relaxed text-gray-600 dark:text-neutral-300 break-words">
        {{ $text }}
    </p>

    <span class="text-xs text-gray-400 dark:text-neutral-500">{{ $date }}</span>
</div>
