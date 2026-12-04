@extends('layouts.app', ['title' => 'Админ: Редактировать книгу'])

@section('content')
<div class="max-w-250 mx-auto">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 sm:gap-5 mb-6 sm:mb-7">
        <div>
            <div class="text-[13px] text-gray-400 dark:text-neutral-500 mb-2">
                <a href="{{ route('admin.index') }}" class="text-primary dark:text-[#A99BFF] font-medium hover:underline">Админ-панель</a> /
                <a href="{{ route('admin.books') }}" class="text-primary dark:text-[#A99BFF] font-medium hover:underline">Книги</a> /
                <span>Редактирование</span>
            </div>
            <h1 class="text-2xl sm:text-[26px] font-bold text-text-main dark:text-white mb-1">Редактировать книгу</h1>
        </div>
        <div class="flex gap-3 items-center w-full sm:w-auto">
            <a href="{{ route('admin.books') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-[#161926] text-text-main dark:text-neutral-200 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800 hover:border-gray-300 dark:hover:border-neutral-600 transition-colors">
                <x-ui.icon name="arrow_left" class="w-4 h-4" />
                <span>К списку книг</span>
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-[#161926] border border-gray-200 dark:border-neutral-800 rounded-[20px] p-5 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.05)] transition-colors">
        @include('pages.admin.partials.book-form', [
            'action' => route('admin.book.update', $book->id),
            'book' => $book,
            'degrees' => $degrees,
            'submitLabel' => 'Сохранить изменения',
        ])
    </div>
</div>
@endsection
