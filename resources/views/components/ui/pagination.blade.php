@props([
    'total' => 10,
    'current' => 1,
])

@php
    $total = max(1, (int) $total);
    $current = max(1, min($total, (int) $current));

    if ($total <= 4) {
        $items = range(1, $total);
    } elseif ($current <= 2) {
        $items = [1, 2, 3, '...', $total];
    } elseif ($current === 3) {
        $items = [1, 2, 3, 4, '...', $total];
    } elseif ($current >= $total - 1) {
        $items = [1, '...', $total - 2, $total - 1, $total];
    } else {
        $items = [1, '...', $current - 1, $current, $current + 1, '...', $total];
    }
@endphp

@if($total >= 2)
    <nav class="mt-10 flex items-center justify-center gap-2 flex-wrap">
        <a
            href="{{ request()->fullUrlWithQuery(['page' => $current - 1]) }}"
            @class([
                'w-9 h-9 rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-[#161926] flex items-center justify-center transition-colors',
                'text-gray-300 dark:text-neutral-600 cursor-not-allowed' => $current <= 1,
                'text-[#0A2843] dark:text-neutral-200 cursor-pointer hover:border-primary hover:text-primary hover:bg-primary-light/50 dark:hover:bg-primary/20' => $current > 1,
            ])
        >
            <x-ui.icon name="chevron_left" class="w-4 h-4" />
        </a>

        @foreach ($items as $item)
            @if ($item === '...')
                <span class="px-1.5 text-[13px] text-neutral-400 dark:text-neutral-500 select-none">...</span>
            @else
                @php $isActive = $item === $current; @endphp
                <a
                    href="{{ request()->fullUrlWithQuery(['page' => $item]) }}"
                    @class([
                        'min-w-9 h-9 px-3 rounded-[10px] border text-[13px] flex items-center justify-center cursor-pointer transition-colors',
                        'border-primary bg-primary text-white font-semibold' => $isActive,
                        'border-gray-200 dark:border-neutral-700 bg-white dark:bg-[#161926] text-[#0A2843] dark:text-neutral-200 font-medium hover:border-primary hover:text-primary hover:bg-primary-light/50 dark:hover:bg-primary/20' => !$isActive,
                    ])
                >
                    {{ $item }}
                </a>
            @endif
        @endforeach

        <a
            href="{{ request()->fullUrlWithQuery(['page' => $current + 1]) }}"
            @class([
                'w-9 h-9 rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-[#161926] flex items-center justify-center transition-colors',
                'text-gray-300 dark:text-neutral-600 cursor-not-allowed' => $current >= $total,
                'text-[#0A2843] dark:text-neutral-200 cursor-pointer hover:border-primary hover:text-primary hover:bg-primary-light/50 dark:hover:bg-primary/20' => $current < $total,
            ])
        >
            <x-ui.icon name="chevron_right" class="w-4 h-4" />
        </a>
    </nav>
@endif
