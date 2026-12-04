<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Кратко Читай - Краткие содержания книг' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (() => {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = savedTheme === 'dark' || savedTheme === 'light'
                ? savedTheme
                : (prefersDark ? 'dark' : 'light');
            document.documentElement.classList.toggle('dark', theme === 'dark');
            document.documentElement.dataset.theme = theme;
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col font-sans text-neutral-800 bg-white dark:bg-[#0F111A] dark:text-neutral-100 antialiased transition-colors duration-200">
    {{-- Шапка сайта --}}
    @include('components.header')

    {{-- Основной контент страницы --}}
    <main class="flex-1 w-full {{ $mainClass ?? 'container-custom py-5 pb-14 sm:py-8 sm:pb-20' }}">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

</body>
</html>
