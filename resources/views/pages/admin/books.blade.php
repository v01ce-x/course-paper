@extends('layouts.app', ['title' => 'Админ: Управление книгами'])

@section('content')
<div class="max-w-295 mx-auto">
    <div class="flex justify-between items-start gap-5 mb-7 flex-wrap">
        <div>
            <span class="inline-block px-2.5 py-1 bg-primary-badge text-primary rounded-full text-xs font-semibold mb-2.5">Панель администратора</span>
            <h1 class="text-[26px] font-bold text-text-main mb-1.5">Управление книгами</h1>
            <p class="text-sm text-neutral-500">Редактирование содержимого страниц, параметров книги и удаление изданий</p>
        </div>
        <div class="flex gap-3 items-center">
            <a href="{{ route('admin.comments') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-gray-200 bg-white text-text-main hover:bg-[#F8F9FA] hover:border-gray-300 transition-colors">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                Модерация комментариев
            </a>
        </div>
    </div>

    {{-- Список книг с возможностью быстрого перехода и удаления --}}
    <div class="bg-white border border-gray-200 rounded-[20px] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)] mb-6">
        <div class="flex justify-between items-center mb-5 pb-3.5 border-b border-border-subtle">
            <h2 class="text-lg font-semibold text-text-main">Список доступных книг</h2>
            <span class="text-[13px] text-gray-400 font-medium">Всего: 3 книги</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr>
                        <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 font-semibold border-b border-gray-200">Обложка</th>
                        <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 font-semibold border-b border-gray-200">Название и автор</th>
                        <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 font-semibold border-b border-gray-200">Категория</th>
                        <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 font-semibold border-b border-gray-200">Страниц</th>
                        <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 font-semibold border-b border-gray-200">Статус</th>
                        <th class="px-3.5 py-3 text-xs uppercase tracking-wider text-gray-400 font-semibold border-b border-gray-200 text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="hover:bg-[#FCFCFD] transition-colors">
                        <td class="w-17.5 p-3.5 align-middle border-b border-border-subtle">
                            <img src="{{ asset('images/figma/img_2.png') }}" alt="Спецназ" class="w-11 h-15 object-cover rounded-[5px] shadow-[0_2px_4px_rgba(0,0,0,0.1)] block">
                        </td>
                        <td class="p-3.5 align-middle border-b border-border-subtle">
                            <div class="font-semibold text-text-main mb-0.5">Спецназ</div>
                            <div class="text-xs text-neutral-500">Виктор Суворов • Военная проза</div>
                        </td>
                        <td class="p-3.5 align-middle border-b border-border-subtle">
                            <span class="inline-block px-2 py-0.5 bg-primary-light text-primary rounded-[5px] text-xs font-medium">Боевик / История</span>
                        </td>
                        <td class="p-3.5 align-middle border-b border-border-subtle text-sm">12 страниц</td>
                        <td class="p-3.5 align-middle border-b border-border-subtle">
                            <span class="inline-flex items-center gap-1.5 text-[13px] font-medium text-[#2B8A3E] before:content-[''] before:inline-block before:w-1.75 before:h-1.75 before:bg-[#2B8A3E] before:rounded-full">Опубликована</span>
                        </td>
                        <td class="p-3.5 align-middle border-b border-border-subtle">
                            <div class="flex gap-2 justify-end">
                                <a href="{{ route('admin.book.edit-pages') }}" class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] bg-primary text-white hover:bg-primary-hover transition-colors">
                                    Редактировать страницы
                                </a>
                                <a href="{{ route('admin.book.delete') }}" class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] bg-accent-orange text-white hover:bg-[#D93815] transition-colors">
                                    Удалить
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-[#FCFCFD] transition-colors">
                        <td class="p-3.5 align-middle border-b border-border-subtle">
                            <img src="{{ asset('images/figma/img_1.png') }}" alt="Тайна леса" class="w-11 h-15 object-cover rounded-[5px] shadow-[0_2px_4px_rgba(0,0,0,0.1)] block">
                        </td>
                        <td class="p-3.5 align-middle border-b border-border-subtle">
                            <div class="font-semibold text-text-main mb-0.5">Тайна леса</div>
                            <div class="text-xs text-neutral-500">Анна Волкова • Фэнтези</div>
                        </td>
                        <td class="p-3.5 align-middle border-b border-border-subtle">
                            <span class="inline-block px-2 py-0.5 bg-primary-light text-primary rounded-[5px] text-xs font-medium">Приключения</span>
                        </td>
                        <td class="p-3.5 align-middle border-b border-border-subtle text-sm">8 страниц</td>
                        <td class="p-3.5 align-middle border-b border-border-subtle">
                            <span class="inline-flex items-center gap-1.5 text-[13px] font-medium text-[#2B8A3E] before:content-[''] before:inline-block before:w-1.75 before:h-1.75 before:bg-[#2B8A3E] before:rounded-full">Опубликована</span>
                        </td>
                        <td class="p-3.5 align-middle border-b border-border-subtle">
                            <div class="flex gap-2 justify-end">
                                <a href="{{ route('admin.book.edit-pages') }}" class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] bg-primary text-white hover:bg-primary-hover transition-colors">
                                    Редактировать страницы
                                </a>
                                <a href="{{ route('admin.book.delete') }}" class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] bg-accent-orange text-white hover:bg-[#D93815] transition-colors">
                                    Удалить
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-[#FCFCFD] transition-colors">
                        <td class="p-3.5 align-middle">
                            <img src="{{ asset('images/figma/img_3.png') }}" alt="Теория времени" class="w-11 \h-15 object-cover rounded-[5px] shadow-[0_2px_4px_rgba(0,0,0,0.1)] block">
                        </td>
                        <td class="p-3.5 align-middle">
                            <div class="font-semibold text-text-main mb-0.5">Теория времени</div>
                            <div class="text-xs text-neutral-500">Роберт Торн • Научпоп</div>
                        </td>
                        <td class="p-3.5 align-middle">
                            <span class="inline-block px-2 py-0.5 bg-primary-light text-primary rounded-[5px] text-xs font-medium">Наука</span>
                        </td>
                        <td class="p-3.5 align-middle text-sm">16 страниц</td>
                        <td class="p-3.5 align-middle">
                            <span class="inline-flex items-center gap-1.5 text-[13px] font-medium text-[#2B8A3E] before:content-[''] before:inline-block before:w-1.75 before:h-1.75 before:bg-[#2B8A3E] before:rounded-full">Опубликована</span>
                        </td>
                        <td class="p-3.5 align-middle">
                            <div class="flex gap-2 justify-end">
                                <a href="{{ route('admin.book.edit-pages') }}" class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] bg-primary text-white hover:bg-primary-hover transition-colors">
                                    Редактировать страницы
                                </a>
                                <a href="{{ route('admin.book.delete') }}" class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] bg-accent-orange text-white hover:bg-[#D93815] transition-colors">
                                    Удалить
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
