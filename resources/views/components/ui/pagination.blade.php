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
                'w-9 h-9 rounded-[10px] border border-gray-200 bg-white flex items-center justify-center transition-colors',
                'text-gray-300 cursor-not-allowed' => $current <= 1,
                'text-[#0A2843] cursor-pointer hover:border-primary hover:text-primary hover:bg-primary-light/50' => $current > 1,
            ])
        >
            <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75">
                <path d="M12.5 5l-5 5 5 5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </a>

        @foreach ($items as $item)
            @if ($item === '...')
                <span class="px-1.5 text-[13px] text-neutral-400 select-none">...</span>
            @else
                @php $isActive = $item === $current; @endphp
                <a
                    href="{{ request()->fullUrlWithQuery(['page' => $item]) }}"
                    @class([
                        'min-w-9 h-9 px-3 rounded-[10px] border text-[13px] flex items-center justify-center cursor-pointer transition-colors',
                        'border-primary bg-primary text-white font-semibold' => $isActive,
                        'border-gray-200 bg-white text-[#0A2843] font-medium hover:border-primary hover:text-primary hover:bg-primary-light/50' => !$isActive,
                    ])
                >
                    {{ $item }}
                </a>
            @endif
        @endforeach

        <a
            href="{{ request()->fullUrlWithQuery(['page' => $current + 1]) }}"
            @class([
                'w-9 h-9 rounded-[10px] border border-gray-200 bg-white flex items-center justify-center transition-colors',
                'text-gray-300 cursor-not-allowed' => $current >= $total,
                'text-[#0A2843] cursor-pointer hover:border-primary hover:text-primary hover:bg-primary-light/50' => $current < $total,
            ])
        >
            <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75">
                <path d="M7.5 5l5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </a>
    </nav>
@endif
