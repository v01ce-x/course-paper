<header class="w-full h-17.5 border-b border-gray-200 bg-white sticky top-0 z-50 flex items-center">
    <div class="container-custom flex justify-between items-center">
        <a href="{{ route('home') }}" class="flex items-center gap-3 no-underline">
            <img src="{{ asset('images/figma/logo.svg') }}" alt="Кратко Читай" class="w-12 h-10 object-contain">
            <span class="text-lg font-bold leading-tight text-black flex flex-col">
                <span>Кратко</span>
                <span>Читай</span>
            </span>
        </a>

        <nav class="flex items-center gap-8">
            @guest
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-[13px] font-medium text-[#0A2843] transition-opacity hover:opacity-80">
                    <span>Войти</span>
                </a>

                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 text-[13px] font-medium text-[#0A2843] transition-opacity hover:opacity-80">
                    <span>Зарегистрироваться</span>
                </a>
            @else
                <a href="{{ route('user-read') }}" class="inline-flex items-center gap-2 text-[13px] font-medium text-[#0A2843] transition-opacity hover:opacity-80">
                    <span class="w-4.5 h-4.5 inline-flex items-center justify-center">
                        <img src="{{ asset('images/figma/reading_icon.svg') }}" alt="Читаю" class="w-full h-full">
                    </span>
                    <span>Прочитано</span>
                    <span class="min-w-6 h-4.25 px-1.5 rounded-full bg-primary text-white text-[10px] font-semibold inline-flex items-center justify-center">
                        {{ Auth::user()->books()->wherePivot('is_read', true)->count() }}
                    </span>
                </a>

                <a href="{{ route('favourites') }}" class="inline-flex items-center gap-2 text-[13px] font-medium text-[#0A2843] transition-opacity hover:opacity-80">
                    <span class="w-4.5 h-4.5 inline-flex items-center justify-center">
                        <img src="{{ asset('images/figma/heart_icon.svg') }}" alt="Избранное" class="w-full h-full">
                    </span>
                    <span>Избранное</span>
                    <span class="min-w-6 h-4.25 px-1.5 rounded-full bg-primary text-white text-[10px] font-semibold inline-flex items-center justify-center">
                        {{ Auth::user()->books()->wherePivot('is_favourite', true)->count() }}
                    </span>
                </a>

                <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 text-[13px] font-medium text-[#0A2843] transition-opacity hover:opacity-80">
                    <span class="w-4.5 h-4.5 inline-flex items-center justify-center">
                        <img src="{{ asset('images/figma/profile_icon.svg') }}" alt="Профиль" class="w-full h-full">
                    </span>
                    <span>Профиль</span>
                </a>
            @endguest
        </nav>
    </div>
</header>
