@extends('layouts.app', ['title' => 'Админ: Управление авторами'])

@section('content')
<div class="max-w-295 mx-auto">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 sm:gap-5 mb-6 sm:mb-7">
        <div>
            <span class="inline-block px-2.5 py-1 bg-primary-badge dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-full text-xs font-semibold mb-2.5">Панель администратора</span>
            <h1 class="text-2xl sm:text-[26px] font-bold text-text-main dark:text-white mb-1">Управление авторами</h1>
        </div>
        <a href="{{ route('admin.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-[#161926] text-text-main dark:text-neutral-200 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800 hover:border-gray-300 dark:hover:border-neutral-600 transition-colors">
            <x-ui.icon name="arrow_left" class="w-4 h-4" />
            <span>В админ-панель</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[400px_1fr] gap-5 sm:gap-6 items-start">
        {{-- Форма добавления автора --}}
        <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-5 sm:p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)] transition-colors">
            <div class="flex justify-between items-center flex-wrap gap-2 mb-5 pb-3.5 border-b border-border-subtle dark:border-neutral-800">
                <h2 class="text-base sm:text-lg font-semibold text-text-main dark:text-white">Добавить автора</h2>
                <span class="inline-block px-2 py-0.5 bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-[5px] text-xs font-medium">Новый автор</span>
            </div>

            <form action="{{ route('admin.authors.create') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <div class="flex flex-col gap-2">
                    <label for="last_name" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Фамилия</label>
                    <input
                        id="last_name"
                        name="last_name"
                        type="text"
                        required
                        value="{{ old('last_name') }}"
                        class="w-full h-11 px-3.5 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70"
                        placeholder="Например: Толстой"
                    >
                    @error('last_name')
                        <span class="text-xs text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="first_name" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Имя</label>
                    <input
                        id="first_name"
                        name="first_name"
                        type="text"
                        required
                        value="{{ old('first_name') }}"
                        class="w-full h-11 px-3.5 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70"
                        placeholder="Например: Лев"
                    >
                    @error('first_name')
                        <span class="text-xs text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="middle_name" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Отчество <span class="text-xs font-normal text-neutral-400">(необязательно)</span></label>
                    <input
                        id="middle_name"
                        name="middle_name"
                        type="text"
                        value="{{ old('middle_name') }}"
                        class="w-full h-11 px-3.5 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70"
                        placeholder="Например: Николаевич"
                    >
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-3 text-sm font-semibold rounded-[10px] bg-primary text-white hover:bg-primary-hover transition-colors cursor-pointer mt-2">
                    Добавить автора
                </button>
            </form>
        </div>

        {{-- Список авторов --}}
        <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-4 sm:p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)] transition-colors">
            <div class="flex justify-between items-center flex-wrap gap-2 mb-5 pb-3.5 border-b border-border-subtle dark:border-neutral-800">
                <h2 class="text-base sm:text-lg font-semibold text-text-main dark:text-white">Список авторов</h2>
                <span class="text-[13px] text-gray-400 dark:text-neutral-500 font-medium">Примеры записей</span>
            </div>

            {{-- Мобильный список авторов (< md) --}}
            <div class="flex flex-col gap-3 md:hidden">
                @foreach ($authors as $author)
                    @php
                        $booksAuthorCount = \App\Models\Author::findOrFail($author->id)->books->count();
                    @endphp
                    <div class="p-3.5 rounded-[12px] border border-gray-200 dark:border-neutral-800 bg-[#FAFAFA] dark:bg-neutral-900/40 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-semibold text-sm text-text-main dark:text-white break-words">
                                {{ $author->last_name }} {{ $author->first_name }} {{ $author->middle_name }}
                            </div>
                            <span class="inline-block mt-1.5 px-2 py-0.5 bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-[5px] text-xs font-medium">
                                {{ $booksAuthorCount }} кн.
                            </span>
                        </div>
                        <form method="POST" action="{{ route('admin.authors.delete', $author->id) }}" class="shrink-0">
                            <button class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[8px] bg-accent-orange text-white hover:bg-[#D93815] transition-colors cursor-pointer">
                                Удалить
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="hidden md:block overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr>
                            <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 dark:text-neutral-500 font-semibold border-b border-gray-200 dark:border-neutral-800">ФИО автора</th>
                            <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 dark:text-neutral-500 font-semibold border-b border-gray-200 dark:border-neutral-800">Книг</th>
                            <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 dark:text-neutral-500 font-semibold border-b border-gray-200 dark:border-neutral-800 text-right">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($authors as $author)
                            <tr class="hover:bg-[#FCFCFD] dark:hover:bg-neutral-800/40 transition-colors">
                                <td class="p-3.5 align-middle border-b border-border-subtle dark:border-neutral-800">
                                    <div class="font-semibold text-text-main dark:text-white">
                                        {{ $author->last_name }} {{ $author->first_name }} {{ $author->middle_name }}
                                    </div>
                                </td>
                                <td class="p-3.5 align-middle border-b border-border-subtle dark:border-neutral-800">
                                    @php
                                        $booksAuthorCount = \App\Models\Author::findOrFail($author->id)->books->count();
                                    @endphp
                                    <span class="inline-block px-2 py-0.5 bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-[5px] text-xs font-medium">
                                        {{ $booksAuthorCount }} кн.
                                    </span>
                                </td>
                                <td class="p-3.5 align-middle border-b border-border-subtle dark:border-neutral-800">
                                    <form method="POST" action="{{ route('admin.authors.delete', $author->id) }}" class="flex gap-2 justify-end">
                                        <button class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] bg-accent-orange text-white hover:bg-[#D93815] transition-colors cursor-pointer">
                                            Удалить
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
