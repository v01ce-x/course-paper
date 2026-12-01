<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Кратко Читай - Краткие содержания книг' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col font-sans text-neutral-800 bg-white antialiased">
    {{-- Шапка сайта --}}
    @include('components.header')

    {{-- Основной контент страницы --}}
    <main class="flex-1 w-full container-custom py-8 pb-20">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

</body>
</html>
