<header class="w-full border-b border-gray-200 dark:border-neutral-800 bg-white dark:bg-[#161926] sticky top-0 z-50 transition-colors duration-200">
    <div class="container-custom h-16 sm:h-17.5 flex justify-between items-center gap-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 no-underline shrink-0">
            <img src="{{ asset('icons/logo.svg') }}" alt="Кратко Читай" class="w-10 h-8 sm:w-12 sm:h-10 object-contain dark:brightness-125 dark:drop-shadow-[0_1px_6px_rgba(169,155,255,0.28)]">
            <span class="text-base sm:text-lg font-bold leading-tight text-black dark:text-white flex flex-col">
                <span>Кратко</span>
                <span>Читай</span>
            </span>
        </a>

        {{-- Десктоп-навигация --}}
        <nav class="hidden md:flex items-center gap-5 lg:gap-7">
            @guest
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-[13px] font-medium text-[#0A2843] dark:text-neutral-200 transition-opacity hover:opacity-80 whitespace-nowrap">
                    <span>Войти</span>
                </a>

                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 text-[13px] font-medium text-[#0A2843] dark:text-neutral-200 transition-opacity hover:opacity-80 whitespace-nowrap">
                    <span>Зарегистрироваться</span>
                </a>
            @else
                @php
                    $readCount = Auth::user()->books()->wherePivot('is_read', true)->count();
                    $favouriteCount = Auth::user()->books()->wherePivot('is_favourite', true)->count();
                @endphp

                <a href="{{ route('user-read') }}" class="inline-flex items-center gap-2 text-[13px] font-medium text-[#0A2843] dark:text-neutral-200 transition-opacity hover:opacity-80 whitespace-nowrap">
                    <span class="w-4.5 h-4.5 inline-flex items-center justify-center shrink-0">
                        <img src="{{ asset('icons/reading_icon.svg') }}" alt="Читаю" class="w-full h-full dark:invert">
                    </span>
                    <span>Прочитано</span>
                    <span class="min-w-6 h-4.25 px-1.5 rounded-full bg-primary text-white text-[10px] font-semibold inline-flex items-center justify-center">
                        {{ $readCount }}
                    </span>
                </a>

                <a href="{{ route('favourites') }}" class="inline-flex items-center gap-2 text-[13px] font-medium text-[#0A2843] dark:text-neutral-200 transition-opacity hover:opacity-80 whitespace-nowrap">
                    <span class="w-4.5 h-4.5 inline-flex items-center justify-center shrink-0">
                        <img src="{{ asset('icons/heart_icon.svg') }}" alt="Избранное" class="w-full h-full dark:invert">
                    </span>
                    <span>Избранное</span>
                    <span class="min-w-6 h-4.25 px-1.5 rounded-full bg-primary text-white text-[10px] font-semibold inline-flex items-center justify-center">
                        {{ $favouriteCount }}
                    </span>
                </a>

                <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 text-[13px] font-medium text-[#0A2843] dark:text-neutral-200 transition-opacity hover:opacity-80 whitespace-nowrap">
                    <span class="w-4.5 h-4.5 inline-flex items-center justify-center shrink-0">
                        <img src="{{ asset('icons/profile_icon.svg') }}" alt="Профиль" class="w-full h-full dark:invert">
                    </span>
                    <span>Профиль</span>
                </a>

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[8px] bg-primary-light dark:bg-primary/20 text-[13px] font-semibold text-primary dark:text-[#A99BFF] transition-opacity hover:opacity-80 whitespace-nowrap">
                        <span>Админ-панель</span>
                    </a>
                @endif
            @endguest

            <button
                type="button"
                data-theme-toggle
                aria-pressed="false"
                aria-label="Переключить на тёмную тему"
                title="Включить тёмную тему"
                class="w-9 h-9 rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800/80 text-[#0A2843] dark:text-neutral-200 hover:border-gray-300 dark:hover:border-neutral-600 inline-flex items-center justify-center transition-colors cursor-pointer shrink-0"
            >
                <svg data-theme-icon="moon" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
                <svg data-theme-icon="sun" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                </svg>
            </button>
        </nav>

        {{-- Мобильные кнопки управления --}}
        <div class="flex md:hidden items-center gap-2">
            <button
                type="button"
                data-theme-toggle
                aria-pressed="false"
                aria-label="Переключить на тёмную тему"
                title="Включить тёмную тему"
                class="w-9 h-9 rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800/80 text-[#0A2843] dark:text-neutral-200 hover:border-gray-300 dark:hover:border-neutral-600 inline-flex items-center justify-center transition-colors cursor-pointer shrink-0"
            >
                <svg data-theme-icon="moon" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
                <svg data-theme-icon="sun" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                </svg>
            </button>

            <button
                type="button"
                data-mobile-menu-toggle
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Открыть меню"
                class="w-9 h-9 rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800/80 text-[#0A2843] dark:text-neutral-200 inline-flex items-center justify-center transition-colors cursor-pointer shrink-0"
            >
                <svg data-menu-icon="open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/>
                </svg>
                <svg data-menu-icon="close" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Мобильное выпадающее меню --}}
    <nav id="mobile-menu" class="hidden md:hidden border-t border-gray-200 dark:border-neutral-800 bg-white dark:bg-[#161926] transition-colors">
        <div class="container-custom py-3 flex flex-col gap-1">
            @guest
                <a href="{{ route('login') }}" class="flex items-center justify-between px-3 py-2.5 rounded-[10px] text-sm font-medium text-[#0A2843] dark:text-neutral-200 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors">
                    <span>Войти</span>
                </a>
                <a href="{{ route('register') }}" class="flex items-center justify-between px-3 py-2.5 rounded-[10px] text-sm font-semibold text-primary dark:text-[#A99BFF] bg-primary-light/60 dark:bg-primary/15 hover:bg-primary-light dark:hover:bg-primary/25 transition-colors">
                    <span>Зарегистрироваться</span>
                </a>
            @else
                <a href="{{ route('user-read') }}" class="flex items-center justify-between px-3 py-2.5 rounded-[10px] text-sm font-medium text-[#0A2843] dark:text-neutral-200 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors">
                    <span class="inline-flex items-center gap-2.5">
                        <img src="{{ asset('icons/reading_icon.svg') }}" alt="" class="w-4.5 h-4.5 dark:invert">
                        <span>Прочитано</span>
                    </span>
                    <span class="min-w-6 h-5 px-2 rounded-full bg-primary text-white text-[11px] font-semibold inline-flex items-center justify-center">
                        {{ $readCount }}
                    </span>
                </a>

                <a href="{{ route('favourites') }}" class="flex items-center justify-between px-3 py-2.5 rounded-[10px] text-sm font-medium text-[#0A2843] dark:text-neutral-200 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors">
                    <span class="inline-flex items-center gap-2.5">
                        <img src="{{ asset('icons/heart_icon.svg') }}" alt="" class="w-4.5 h-4.5 dark:invert">
                        <span>Избранное</span>
                    </span>
                    <span class="min-w-6 h-5 px-2 rounded-full bg-primary text-white text-[11px] font-semibold inline-flex items-center justify-center">
                        {{ $favouriteCount }}
                    </span>
                </a>

                <a href="{{ route('profile') }}" class="flex items-center justify-between px-3 py-2.5 rounded-[10px] text-sm font-medium text-[#0A2843] dark:text-neutral-200 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors">
                    <span class="inline-flex items-center gap-2.5">
                        <img src="{{ asset('icons/profile_icon.svg') }}" alt="" class="w-4.5 h-4.5 dark:invert">
                        <span>Профиль</span>
                    </span>
                </a>

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.index') }}" class="mt-1 flex items-center justify-center px-3 py-2.5 rounded-[10px] bg-primary-light dark:bg-primary/20 text-sm font-semibold text-primary dark:text-[#A99BFF] hover:opacity-85 transition-opacity">
                        <span>Админ-панель</span>
                    </a>
                @endif
            @endguest
        </div>
    </nav>
</header>
