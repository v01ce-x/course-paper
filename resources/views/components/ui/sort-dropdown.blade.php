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

<div class="relative inline-block" data-sort-dropdown>
    <button
        type="button"
        data-sort-toggle
        class="flex items-center gap-2 px-3.5 py-2 border border-gray-200 rounded-[10px] bg-white text-[13px] text-gray-600 cursor-pointer hover:border-gray-300 transition-colors whitespace-nowrap"
    >
        <img src="{{ asset('images/figma/sort_icon.svg') }}" alt="" class="w-3.5 h-3.5 shrink-0">
        <span data-sort-current>{{ $options[$currentSort] ?? 'Сортировка' }}</span>
        <svg data-sort-chevron class="w-3.5 h-3.5 text-gray-400 transition-transform duration-150 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75">
            <path d="M6 8l4 4 4-4" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </button>

    <div
        data-sort-menu
        role="listbox"
        class="hidden absolute left-0 sm:left-auto sm:right-0 mt-2 w-56 bg-white border border-gray-200 rounded-xl shadow-[0_8px_24px_rgba(11,41,68,0.10)] py-1.5 z-40"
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
                    'bg-primary-light text-primary font-medium' => $isActive,
                    'text-neutral-700 hover:bg-gray-50 hover:text-text-main' => !$isActive,
                ])
            >
                <span>{{ $label }}</span>
                <svg
                    data-sort-check
                    @class(['w-4 h-4 text-primary shrink-0', 'hidden' => !$isActive])
                    viewBox="0 0 20 20"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path d="M5 10.5l3.5 3.5L15 7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        @endforeach
    </div>
</div>
