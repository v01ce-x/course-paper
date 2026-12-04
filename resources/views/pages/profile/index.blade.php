@extends('layouts.app', ['title' => 'Профиль - Кратко Читай'])

@section('content')
<div class="max-w-215 mx-auto flex flex-col gap-6 sm:gap-8">
    <div class="bg-white dark:bg-[#161926] rounded-[20px] p-5 sm:p-8 shadow-[0_2px_8px_rgba(0,0,0,0.05)] border border-gray-200 dark:border-neutral-800 transition-colors">
        <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-6 mb-6 sm:mb-8 text-center sm:text-left">
            <div class="w-18 h-18 sm:w-21 sm:h-21 rounded-full bg-primary-light dark:bg-primary/20 border-2 border-primary flex items-center justify-center text-[28px] sm:text-[32px] font-bold text-primary dark:text-[#A99BFF] shrink-0">
                <span>{{ mb_substr($user->FIO ?? 'П', 0, 1) }}</span>
            </div>

            <div class="flex flex-col gap-1 items-center sm:items-start min-w-0 w-full">
                <h1 class="text-xl sm:text-[22px] font-bold text-black dark:text-white break-words max-w-full">{{ $user->FIO }}</h1>
                <span class="text-sm text-neutral-500 dark:text-neutral-400 break-all">{{ $user->email }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-primary-soft dark:bg-primary/20 text-primary dark:text-[#A99BFF]">читатель</span>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-2 sm:gap-5 py-4 sm:py-5 border-y border-gray-200 dark:border-neutral-800 text-center">
            <div>
                <div class="text-xl sm:text-2xl font-bold text-primary dark:text-[#A99BFF]">{{ (int) Auth::user()->books()->wherePivot('is_read', true)->count() }}</div>
                <div class="text-[11px] sm:text-[13px] text-neutral-500 dark:text-neutral-400 mt-0.5 leading-tight">книг прочитано</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-primary dark:text-[#A99BFF]">{{ (int) Auth::user()->created_at->diffInDays(now()) }}</div>
                <div class="text-[11px] sm:text-[13px] text-neutral-500 dark:text-neutral-400 mt-0.5 leading-tight">дней на сайте</div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-bold text-primary dark:text-[#A99BFF]">{{ (int) Auth::user()->reviews()->count() }}</div>
                <div class="text-[11px] sm:text-[13px] text-neutral-500 dark:text-neutral-400 mt-0.5 leading-tight">отзывов</div>
            </div>
        </div>

        <div class="mt-6">
            <h2 class="text-base sm:text-lg font-bold text-black dark:text-white mb-3 sm:mb-4">Контактная информация</h2>
            <div class="flex flex-col gap-2 sm:gap-3">
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4 py-2.5 border-b border-[#F0F0F0] dark:border-neutral-800 text-sm">
                    <span class="text-neutral-500 dark:text-neutral-400 shrink-0">ФИО</span>
                    <span class="font-medium text-[#0A2843] dark:text-neutral-200 break-words sm:text-right">{{ $user->FIO }}</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4 py-2.5 border-b border-[#F0F0F0] dark:border-neutral-800 text-sm">
                    <span class="text-neutral-500 dark:text-neutral-400 shrink-0">Телефон</span>
                    <span class="font-medium text-[#0A2843] dark:text-neutral-200 break-words sm:text-right">{{ $user->formatted_phone ?? 'Не указан' }}</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4 py-2.5 border-b border-[#F0F0F0] dark:border-neutral-800 text-sm">
                    <span class="text-neutral-500 dark:text-neutral-400 shrink-0">Email</span>
                    <span class="font-medium text-[#0A2843] dark:text-neutral-200 break-all sm:text-right">{{ $user->email }}</span>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <h2 class="text-base sm:text-lg font-bold text-black dark:text-white mb-3 sm:mb-4">Настройки</h2>
            <div class="flex flex-col gap-3">
                <div class="flex justify-between items-center flex-wrap gap-3 py-2.5 text-sm">
                    <span class="text-neutral-500 dark:text-neutral-400">Тема</span>
                    <div class="flex items-center gap-2.5 sm:gap-3">
                        <button type="button" data-theme-set="light" aria-pressed="true" class="px-3.5 py-1.5 rounded-[5px] border border-primary text-[13px] font-medium bg-primary text-white transition-colors cursor-pointer">Светлая</button>
                        <button type="button" data-theme-set="dark" aria-pressed="false" class="px-3.5 py-1.5 rounded-[5px] border border-gray-200 dark:border-neutral-700 text-[13px] font-medium bg-white dark:bg-neutral-800 text-neutral-700 dark:text-neutral-200 hover:border-gray-300 dark:hover:border-neutral-600 transition-colors cursor-pointer">Тёмная</button>
                    </div>
                </div>
            </div>

            @if($user?->role === 'admin')
                <a href="{{ route('admin.index') }}" class="mt-6 bg-primary-soft dark:bg-primary/25 border border-primary text-primary dark:text-[#A99BFF] rounded-xl py-3 w-full justify-center font-medium inline-flex items-center gap-1.5 hover:opacity-80 transition-opacity cursor-pointer">
                    <span>Перейти в админ-панель</span>
                </a>
            @endif

            <a href="{{ route('profile.edit') }}" class="mt-6 bg-primary-light dark:bg-primary/20 border border-primary text-primary dark:text-[#A99BFF] rounded-xl py-3 w-full justify-center font-medium inline-flex items-center gap-1.5 hover:opacity-80 transition-opacity cursor-pointer">
                <span>Редактировать профиль</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button class="mt-6 bg-primary text-primary-light rounded-xl py-3 w-full justify-center font-medium inline-flex items-center gap-1.5 hover:opacity-80 transition-opacity cursor-pointer">
                    <span>Выйти из аккаунта</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
