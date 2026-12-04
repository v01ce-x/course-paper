@extends('layouts.app', ['title' => 'Админ: Управление книгами'])

@section('content')
<div class="max-w-295 mx-auto">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 sm:gap-5 mb-6 sm:mb-7">
        <div>
            <span class="inline-block px-2.5 py-1 bg-primary-badge dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-full text-xs font-semibold mb-2.5">Панель администратора</span>
            <h1 class="text-2xl sm:text-[26px] font-bold text-text-main dark:text-white mb-1">Управление книгами</h1>
        </div>
        <div class="flex flex-col sm:flex-row gap-2.5 sm:gap-3 items-stretch sm:items-center w-full sm:w-auto">
            <a href="{{ route('admin.book.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-[10px] bg-primary text-white hover:bg-primary-hover transition-colors">
                + Добавить книгу
            </a>
            <a href="{{ route('admin.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-[#161926] text-text-main dark:text-neutral-200 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800 hover:border-gray-300 dark:hover:border-neutral-600 transition-colors">
                <x-ui.icon name="arrow_left" class="w-4 h-4" />
                <span>В админ-панель</span>
            </a>
        </div>
    </div>

    {{-- Список книг с возможностью быстрого перехода и удаления --}}
    @if (session('success'))
        <div class="mb-5 px-4 py-3 rounded-[12px] bg-[#EBFBEE] dark:bg-emerald-950/40 border border-[#B2F2BB] dark:border-emerald-900/60 text-sm font-medium text-[#2B8A3E] dark:text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-4 sm:p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)] mb-6 transition-colors">
        <div class="flex justify-between items-center flex-wrap gap-2 mb-5 pb-3.5 border-b border-border-subtle dark:border-neutral-800">
            <h2 class="text-base sm:text-lg font-semibold text-text-main dark:text-white">Список доступных книг</h2>
            <span class="text-[13px] text-gray-400 dark:text-neutral-500 font-medium">Всего: {{ $books->count() }} кн.</span>
        </div>

        {{-- Мобильный список карточек (< md) --}}
        <div class="flex flex-col gap-3 md:hidden">
            @forelse ($books as $book)
                <div class="p-3.5 rounded-[12px] border border-gray-200 dark:border-neutral-800 bg-[#FAFAFA] dark:bg-neutral-900/40 flex flex-col gap-3">
                    <div class="flex items-start gap-3">
                        <img src="{{ asset($book->img) }}" alt="{{ $book->title }}" class="w-12 h-16 object-cover rounded-[6px] shadow-[0_2px_4px_rgba(0,0,0,0.1)] shrink-0 block">
                        <div class="min-w-0 flex-1">
                            <div class="font-semibold text-sm text-text-main dark:text-white break-words">{{ $book->title }}</div>
                            <div class="text-xs text-neutral-500 dark:text-neutral-400 mt-0.5 break-words">
                                {{ $book->author ? trim($book->author->last_name . ' ' . $book->author->first_name . ' ' . $book->author->middle_name) : 'Автор не указан' }}
                            </div>
                            <span class="inline-block mt-2 px-2 py-0.5 bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-[5px] text-xs font-medium">
                                {{ $book->genre?->genre ?? 'Без жанра' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex gap-2 pt-2 border-t border-border-subtle dark:border-neutral-800">
                        <a href="{{ route('admin.book.edit', $book->id) }}" class="flex-1 inline-flex items-center justify-center px-3 py-2 text-[13px] font-semibold rounded-[8px] bg-primary text-white hover:bg-primary-hover transition-colors">
                            Редактировать
                        </a>
                        <form method="POST" action="{{ route('admin.book.delete', $book->id) }}" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-2 text-[13px] font-semibold rounded-[8px] bg-accent-orange text-white hover:bg-[#D93815] transition-colors cursor-pointer">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-neutral-500 dark:text-neutral-400">
                    Книги пока не добавлены
                </div>
            @endforelse
        </div>

        {{-- Таблица для десктопа (md+) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr>
                        <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 dark:text-neutral-500 font-semibold border-b border-gray-200 dark:border-neutral-800">Обложка</th>
                        <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 dark:text-neutral-500 font-semibold border-b border-gray-200 dark:border-neutral-800">Название и автор</th>
                        <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 dark:text-neutral-500 font-semibold border-b border-gray-200 dark:border-neutral-800">Жанр</th>
                        <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 dark:text-neutral-500 font-semibold border-b border-gray-200 dark:border-neutral-800 text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr class="hover:bg-[#FCFCFD] dark:hover:bg-neutral-800/40 transition-colors">
                            <td class="w-17.5 p-3.5 align-middle border-b border-border-subtle dark:border-neutral-800">
                                <img src="{{ asset($book->img) }}" alt="{{ $book->title }}" class="w-11 h-15 object-cover rounded-[5px] shadow-[0_2px_4px_rgba(0,0,0,0.1)] block">
                            </td>
                            <td class="p-3.5 align-middle border-b border-border-subtle dark:border-neutral-800">
                                <div class="font-semibold text-text-main dark:text-white mb-0.5">{{ $book->title }}</div>
                                <div class="text-xs text-neutral-500 dark:text-neutral-400">
                                    {{ $book->author ? trim($book->author->last_name . ' ' . $book->author->first_name . ' ' . $book->author->middle_name) : 'Автор не указан' }}
                                </div>
                            </td>
                            <td class="p-3.5 align-middle border-b border-border-subtle dark:border-neutral-800">
                                <span class="inline-block px-2 py-0.5 bg-primary-light dark:bg-primary/20 text-primary dark:text-[#A99BFF] rounded-[5px] text-xs font-medium">
                                    {{ $book->genre?->genre ?? 'Без жанра' }}
                                </span>
                            </td>
                            <td class="p-3.5 align-middle border-b border-border-subtle dark:border-neutral-800">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('admin.book.edit', $book->id) }}" class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] bg-primary text-white hover:bg-primary-hover transition-colors">
                                        Редактировать
                                    </a>
                                    <form method="POST" action="{{ route('admin.book.delete', $book->id) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] bg-accent-orange text-white hover:bg-[#D93815] transition-colors cursor-pointer">
                                            Удалить
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-sm text-neutral-500 dark:text-neutral-400">
                                Книги пока не добавлены
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
