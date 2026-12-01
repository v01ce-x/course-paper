@extends('layouts.app', ['title' => 'Админ: Редактирование страниц книги'])

@section('content')
<div class="max-w-295 mx-auto">
    <div class="flex justify-between items-start gap-5 mb-7 flex-wrap">
        <div>
            <div class="text-[13px] text-gray-400 mb-2">
                <a href="{{ route('admin.book') }}" class="text-primary font-medium hover:underline">← Все книги</a> / <span>Спецназ</span>
            </div>
            <h1 class="text-[26px] font-bold text-text-main mb-1.5">Редактирование содержимого страниц книги</h1>
            <p class="text-sm text-neutral-500">Книга: <strong>«Спецназ»</strong> • Выберите страницу и отредактируйте её текст и главу</p>
        </div>
        <div class="flex gap-3 items-center">
            <a href="{{ route('book.read') }}" target="_blank" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-gray-200 bg-white text-text-main hover:bg-[#F8F9FA] hover:border-gray-300 transition-colors">
                Просмотр в читалке ↗
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-6 items-start">
        {{-- Список страниц слева --}}
        <div>
            <div class="bg-white border border-gray-200 rounded-[20px] p-4 shadow-[0_2px_8px_rgba(0,0,0,0.05)]">
                <div class="flex justify-between items-center mb-5 pb-3.5 border-b border-border-subtle">
                    <h3 class="text-lg font-semibold text-text-main">Страницы книги</h3>
                    <button type="button" class="inline-flex items-center justify-center px-3 py-1.5 text-[13px] font-semibold rounded-[5px] border border-gray-200 bg-white text-text-main hover:bg-[#F8F9FA] hover:border-gray-300 transition-colors cursor-pointer">+ Добавить</button>
                </div>
                <div class="flex flex-col gap-2">
                    <button type="button" class="flex items-center gap-3 p-2.5 bg-[#F8F9FA] border border-transparent rounded-[10px] text-left cursor-pointer w-full hover:bg-[#F1F3F5] transition-colors">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-[5px] bg-white text-primary font-bold text-xs shadow-[0_1px_3px_rgba(0,0,0,0.06)] shrink-0">1-2</span>
                        <div class="flex flex-col overflow-hidden">
                            <span class="text-[13px] font-semibold text-text-main truncate">Глава 1: Начало службы</span>
                            <span class="text-[11px] text-gray-400 truncate">Первые шаги молодого бойца...</span>
                        </div>
                    </button>
                    <button type="button" class="flex items-center gap-3 p-2.5 bg-[#F8F9FA] border border-transparent rounded-[10px] text-left cursor-pointer w-full hover:bg-[#F1F3F5] transition-colors">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-[5px] bg-white text-primary font-bold text-xs shadow-[0_1px_3px_rgba(0,0,0,0.06)] shrink-0">3-4</span>
                        <div class="flex flex-col overflow-hidden">
                            <span class="text-[13px] font-semibold text-text-main truncate">Глава 2: Марш-бросок</span>
                            <span class="text-[11px] text-gray-400 truncate">Тренировки в суровых условиях...</span>
                        </div>
                    </button>
                    <button type="button" class="flex items-center gap-3 p-2.5 bg-primary-light border border-primary rounded-[10px] text-left cursor-pointer w-full transition-colors">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-[5px] bg-white text-primary font-bold text-xs shadow-[0_1px_3px_rgba(0,0,0,0.06)] shrink-0">5-6</span>
                        <div class="flex flex-col overflow-hidden">
                            <span class="text-[13px] font-semibold text-text-main truncate">Глава 3: Операция</span>
                            <span class="text-[11px] text-gray-400 truncate">В самой глуши старинного леса...</span>
                        </div>
                    </button>
                    <button type="button" class="flex items-center gap-3 p-2.5 bg-[#F8F9FA] border border-transparent rounded-[10px] text-left cursor-pointer w-full hover:bg-[#F1F3F5] transition-colors">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-[5px] bg-white text-primary font-bold text-xs shadow-[0_1px_3px_rgba(0,0,0,0.06)] shrink-0">7-8</span>
                        <div class="flex flex-col overflow-hidden">
                            <span class="text-[13px] font-semibold text-text-main truncate">Глава 4: Возвращение</span>
                            <span class="text-[11px] text-gray-400 truncate">Итоги операции и отчёт...</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        {{-- Редактор содержимого разворота / страницы справа --}}
        <div>
            <div class="bg-white border border-gray-200 rounded-[20px] p-6 shadow-[0_2px_8px_rgba(0,0,0,0.05)] mb-6">
                <div class="flex justify-between items-center mb-5 pb-3.5 border-b border-border-subtle">
                    <h2 class="text-lg font-semibold text-text-main">Содержимое разворота: Страницы 5 и 6</h2>
                    <span class="inline-block px-2.5 py-1 bg-primary-badge text-primary rounded-full text-xs font-semibold">Черновик сохранён</span>
                </div>

                <form action="#" method="POST" onsubmit="return false;" class="flex flex-col gap-5">
                    {{-- Две колонки, имитирующие разворот книги --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-1">
                        {{-- Левая страница --}}
                        <div class="bg-[#FBFBFC] border border-gray-200 rounded-[10px] p-4 flex flex-col gap-4">
                            <div class="mb-1">
                                <span class="inline-block px-2 py-0.5 bg-primary-light text-primary rounded-[5px] text-xs font-medium">Левая страница (№ 5)</span>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-[#0A2843]">Название главы / подзаголовок</label>
                                <input type="text" class="w-full h-11 px-3.5 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-white" value="Тайна леса">
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-[#0A2843]">Текст левой страницы</label>
                                <textarea class="w-full p-3.5 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-white resize-y leading-relaxed min-h-45" rows="10">Давным-давно, в самой глуши старинного леса, где лучи солнца редко касались земли, жил странный старик, знающий язык ветра и пения птиц.
                                    Говорили, что он мог остановить дождь одним взглядом, а его сад цвёл даже в лютые морозы.
                                </textarea>
                            </div>
                        </div>

                        {{-- Правая страница --}}
                        <div class="bg-[#FBFBFC] border border-gray-200 rounded-[10px] p-4 flex flex-col gap-4">
                            <div class="mb-1">
                                <span class="inline-block px-2 py-0.5 bg-primary-light text-primary rounded-[5px] text-xs font-medium">Правая страница (№ 6)</span>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-[#0A2843]">Название главы / подзаголовок</label>
                                <input type="text" class="w-full h-11 px-3.5 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-white" value="Путь героя">
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-[#0A2843]">Текст правой страницы</label>
                                <textarea class="w-full p-3.5 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-white resize-y leading-relaxed min-h-45" rows="10">Молодой путник, решивший найти этого мудреца, шёл три дня и три ночи, не зная покоя. Его сердце билось в ритме барабанов судьбы.

А когда он наконец увидел дымок над хижиной — понял: путешествие только начинается.</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Степень подробности текста для этой страницы --}}
                    <div class="bg-[#F9F9FB] border border-gray-200 rounded-[10px] p-4">
                        <label class="text-sm font-medium text-[#0A2843] block mb-2">Уровень детализации пересказа:</label>
                        <div class="flex gap-5 flex-wrap">
                            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                                <input type="radio" name="degree" value="short" class="accent-primary">
                                <span>Кратко (Самая суть)</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                                <input type="radio" name="degree" value="medium" checked class="accent-primary">
                                <span>Средне (Оптимальный пересказ)</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                                <input type="radio" name="degree" value="full" class="accent-primary">
                                <span>Подробно (Все детали сюжета)</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-4 border-t border-border-subtle flex-wrap">
                        <button class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-[10px] bg-primary text-white hover:bg-primary-hover transition-colors cursor-pointer">
                            Сохранить изменения
                        </button>
                        <button type="button" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-gray-200 bg-white text-text-main hover:bg-[#F8F9FA] hover:border-gray-300 transition-colors cursor-pointer">
                            Отмена
                        </button>
                        <button type="button" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-[10px] border border-[#FFC9C9] bg-[#FFF5F5] text-[#E03131] hover:bg-[#FFE3E3] transition-colors cursor-pointer ml-auto">
                            Удалить этот разворот
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
