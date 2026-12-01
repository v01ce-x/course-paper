@extends('layouts.app', ['title' => 'Админ: Удаление книги'])

@section('content')
<div class="max-w-170 mx-auto">
    <div class="bg-white border border-gray-200 rounded-[20px] p-8 sm:p-9 shadow-[0_4px_20px_rgba(0,0,0,0.08)] text-center">
        <div class="w-18 h-18 bg-[#FFF0ED] rounded-full flex items-center justify-center mx-auto mb-5">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#F24822" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 6h18"></path>
                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                <line x1="10" y1="11" x2="10" y2="17"></line>
                <line x1="14" y1="11" x2="14" y2="17"></line>
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-text-main mb-2.5">Удаление книги</h1>
        <p class="text-[15px] text-neutral-500 leading-normal mb-6">
            Вы уверены, что хотите безвозвратно удалить эту книгу из каталога? Все связанные страницы текста, иллюстрации и история чтения пользователей будут стёрты.
        </p>

        {{-- Карточка книги, которую собираются удалить --}}
        <div class="flex gap-4.5 bg-[#F9F9FA] border border-gray-200 rounded-[10px] p-4 text-left mb-6 items-center">
            <img src="{{ asset('images/figma/img_2.png') }}" alt="Спецназ" class="w-17.5 h-25 object-cover rounded-[5px] shadow-[0_2px_6px_rgba(0,0,0,0.1)] shrink-0">
            <div class="flex-1">
                <span class="text-xs text-gray-400 font-medium">Виктор Суворов</span>
                <h3 class="text-[17px] font-bold text-text-main my-0.5">Спецназ</h3>
                <p class="text-[13px] text-neutral-500 leading-snug mb-2">
                    Книга о боевых операциях советского спецназа ГРУ в условиях войны, предательства и сложных моральных выборов.
                </p>
                <div class="text-xs text-primary font-semibold">
                    <span>12 страниц</span> • <span>34 отзыва</span> • <span>1 420 читателей</span>
                </div>
            </div>
        </div>

        {{-- Опция архивации или удаления комментариев --}}
        <div class="flex flex-col gap-2.5 text-left mb-7 p-3.5 bg-[#FFFDFD] border border-dashed border-[#FFC9C9] rounded-[10px]">
            <label class="inline-flex items-center gap-2 text-sm text-text-main cursor-pointer">
                <input type="checkbox" checked class="accent-primary">
                <span>Удалить также все отзывы и комментарии пользователей к этой книге</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm text-text-main cursor-pointer">
                <input type="checkbox" class="accent-primary">
                <span>Отправить уведомление читателям, добавившим книгу в «Избранное»</span>
            </label>
        </div>

        {{-- Кнопки подтверждения / отмены --}}
        <div class="flex gap-3.5 flex-col sm:flex-row">
            <form action="#" method="POST" onsubmit="return false;" class="flex-1">
                <button class="w-full inline-flex items-center justify-center px-4 py-3 text-sm font-semibold rounded-[10px] bg-accent-orange text-white hover:bg-[#D93815] transition-colors cursor-pointer">
                    Подтвердить и удалить книгу
                </button>
            </form>
            <a href="{{ route('admin.book') }}" class="flex-1 inline-flex items-center justify-center px-4 py-3 text-sm font-semibold rounded-[10px] border border-gray-200 bg-white text-text-main hover:bg-[#F8F9FA] hover:border-gray-300 transition-colors text-center">
                Отмена (вернуться назад)
            </a>
        </div>
    </div>
</div>
@endsection
