@extends('layouts.app', ['title' => 'Редактирование профиля - Кратко Читай'])

@section('content')
<div class="max-w-120 mx-auto my-7 bg-white rounded-[20px] p-8 sm:p-10 shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-200">
    <h1 class="text-2xl font-bold text-center mb-7 text-black">Редактирование</h1>

    <form class="flex flex-col gap-5" action="{{ route('profile.edit.post') }}" method="POST">
        <div class="flex flex-col gap-2">
            <label for="FIO" class="text-sm font-medium text-[#0A2843]">ФИО</label>
            <input type="text" id="FIO" name="FIO" class="w-full h-13 px-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" placeholder="Введите ваше имя" value="{{ $user->FIO }}">
        </div>

        <div class="flex flex-col gap-2">
            <label for="email" class="text-sm font-medium text-[#0A2843]">Email</label>
            <input type="email" id="email" name="email" class="w-full h-13 px-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" placeholder="example@gmail.com" value="{{ $user->email }}">
        </div>

        <div class="flex flex-col gap-2">
            <label for="phone" class="text-sm font-medium text-[#0A2843]">Номер телефона</label>
            <input type="tel" id="phone" name="phone" class="w-full h-13 px-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" placeholder="+7 (994) 342-23-54" value="{{ $user->phone }}">
        </div>

        <button class="w-full h-13.5 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-base font-semibold cursor-pointer mt-2.5 transition-colors">
            Отредактировать
        </button>

        <div class="text-center text-[13px] text-neutral-500 mt-4">
            <a href="{{ route('profile') }}" class="text-primary hover:text-primary-hover font-semibold">← Вернуться в профиль</a>
        </div>
    </form>
</div>
@endsection
