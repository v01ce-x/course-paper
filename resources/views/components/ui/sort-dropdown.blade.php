@php
    $options = [
        'default' => 'По умолчанию',
        'rating_desc' => 'По рейтингу',
        'newest' => 'Сначала новые',
        'oldest' => 'Сначала старые',
        'title_asc' => 'По названию (А–Я)',
        'title_desc' => 'По названию (Я–А)',
    ];

    $currentSort = request()->query('sort', 'default');
@endphp

<div class="relative inline-block w-full sm:w-auto" data-sort-dropdown>
    <button
        type="button"
        data-sort-toggle
        class="w-full sm:w-auto flex items-center justify-between sm:justify-start gap-2 px-3.5 py-2 border border-gray-200 dark:border-neutral-700 rounded-[10px] bg-white dark:bg-[#161926] text-[13px] text-gray-600 dark:text-neutral-300 cursor-pointer hover:border-gray-300 dark:hover:border-neutral-600 transition-colors whitespace-nowrap"
    >
        <span class="inline-flex items-center gap-2 min-w-0">
            <img src="{{ asset('icons/sort_icon.svg') }}" alt="" class="w-3.5 h-3.5 shrink-0">
            <span data-sort-current class="truncate">{{ $options[$currentSort] ?? 'Сортировка' }}</span>
        </span>
        <x-ui.icon name="chevron_down" data-sort-chevron class="w-3.5 h-3.5 text-gray-400 transition-transform duration-150 shrink-0" />
    </button>

    <div
        data-sort-menu
        role="listbox"
        class="hidden absolute left-0 sm:left-auto sm:right-0 mt-2 w-full sm:w-56 bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-700 rounded-xl shadow-[0_8px_24px_rgba(11,41,68,0.10)] dark:shadow-[0_8px_24px_rgba(0,0,0,0.45)] py-1.5 z-40"
    >
        @foreach ($options as $key => $label)
            @php $isActive = $key === $currentSort; @endphp
            <a
                href="{{ request()->fullUrlWithQuery(['sort' => $key]) }}"
                data-sort-option="{{ $key }}"
                data-sort-label="{{ $label }}"
                role="option"
                @class([
                    'w-full flex items-center justify-between gap-2 px-3.5 py-2 text-[13px] text-left cursor-pointer transition-colors',
                    'bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] font-medium' => $isActive,
                    'text-neutral-700 dark:text-neutral-200 hover:bg-gray-50 dark:hover:bg-neutral-800 hover:text-text-main dark:hover:text-white' => !$isActive,
                ])
            >
                <span>{{ $label }}</span>
                <x-ui.icon name="check" data-sort-check @class(['w-4 h-4 text-primary dark:text-[#A99BFF] shrink-0', 'hidden' => !$isActive]) />
            </a>
        @endforeach
    </div>
</div>
