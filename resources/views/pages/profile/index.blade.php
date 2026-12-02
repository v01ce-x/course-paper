@extends('layouts.app', ['title' => 'Профиль - Кратко Читай'])

@section('content')
<div class="max-w-215 mx-auto flex flex-col gap-8">
    <div class="bg-white rounded-[20px] p-8 shadow-[0_2px_8px_rgba(0,0,0,0.05)] border border-gray-200">
        <div class="flex items-center gap-6 mb-8">
            <div class="w-21 h-21 rounded-full bg-primary-light border-2 border-primary flex items-center justify-center text-[32px] font-bold text-primary shrink-0">
                <span>А</span>
            </div>

            <div class="flex flex-col gap-1 items-start">
                <h1 class="text-[22px] font-bold text-black">{{ $user->FIO }}</h1>
                <span class="text-sm text-neutral-500">{{ $user->email }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-primary-soft text-primary">читатель</span>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-5 py-5 border-y border-gray-200 text-center">
            <div>
                <div class="text-2xl font-bold text-primary">{{ (int) Auth::user()->books()->wherePivot('is_read', true)->count() }}</div>
                <div class="text-[13px] text-neutral-500 mt-0.5">книг прочитано</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-primary">{{ (int) Auth::user()->created_at->diffInDays(now()) }}</div>
                <div class="text-[13px] text-neutral-500 mt-0.5">дней на сайте</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-primary">{{ (int) Auth::user()->reviews()->count() }}</div>
                <div class="text-[13px] text-neutral-500 mt-0.5">отзывов</div>
            </div>
        </div>

        <div class="mt-6">
            <h2 class="text-lg font-bold text-black mb-4">Контактная информация</h2>
            <div class="flex flex-col gap-3">
                <div class="flex justify-between py-2.5 border-b border-[#F0F0F0] text-sm">
                    <span class="text-neutral-500">ФИО</span>
                    <span class="font-medium text-[#0A2843]">{{ $user->FIO }}</span>
                </div>
                <div class="flex justify-between py-2.5 border-b border-[#F0F0F0] text-sm">
                    <span class="text-neutral-500">Телефон</span>
                    <span class="font-medium text-[#0A2843]">{{ $user->formatted_phone ?? 'Не указан' }}</span>
                </div>
                <div class="flex justify-between py-2.5 border-b border-[#F0F0F0] text-sm">
                    <span class="text-neutral-500">Email</span>
                    <span class="font-medium text-[#0A2843]">{{ $user->email }}</span>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <h2 class="text-lg font-bold text-black mb-4">Настройки</h2>
            <div class="flex flex-col gap-3">
                <div class="flex justify-between items-center py-2.5 text-sm">
                    <span class="text-neutral-500">Тема</span>
                    <div class="flex items-center gap-3">
                        <button type="button" class="px-3.5 py-1.5 rounded-[5px] border border-primary text-[13px] font-medium bg-primary text-white cursor-pointer">Светлая</button>
                        <button type="button" class="px-3.5 py-1.5 rounded-[5px] border border-gray-200 text-[13px] font-medium bg-white hover:border-gray-300 transition-colors cursor-pointer">Тёмная</button>
                    </div>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}" class="mt-6 bg-primary-light border border-primary text-primary rounded-xl py-3 w-full justify-center font-medium inline-flex items-center gap-1.5 hover:opacity-80 transition-opacity cursor-pointer">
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
