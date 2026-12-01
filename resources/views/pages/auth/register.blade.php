@extends('layouts.app', ['title' => 'Создать аккаунт - Кратко Читай'])

@section('content')
<div class="w-full max-w-120 mx-auto my-10 bg-white rounded-[20px] p-8 sm:p-11 shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-200">
    <h1 class="text-2xl font-bold text-center text-black mb-8">Создать аккаунт</h1>

    <form class="flex flex-col gap-5" action="{{ route('register.post') }}" method="POST">
        @csrf

        <div class="flex flex-col gap-2">
            @if($errors->has('FIO'))
                <span class="text-red-400">{{ $errors->first('FIO') }}</span>
            @else
                <label for="FIO" class="text-sm font-medium text-[#0A2843]">ФИО</label>
            @endif
            <input name="FIO" id="FIO" type="text" autocomplete="off" class="w-full h-13 px-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" placeholder="Введите ваше имя" value="{{ old('FIO') }}">
        </div>

        <div class="flex flex-col gap-2">
            @if($errors->has('email'))
                <span class="text-red-400">{{ $errors->first('email') }}</span>
            @else
                <label for="email" class="text-sm font-medium text-[#0A2843]">Почта</label>
            @endif
            <input name="email" id="email" type="email" autocomplete="off" class="w-full h-13 px-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" placeholder="example@gmail.com" value="{{ old('email') }}">
        </div>

        <div class="flex flex-col gap-2">
            <label for="password" class="text-sm font-medium text-[#0A2843]">Пароль</label>
            <input name="password" id="password" type="password" autocomplete="off" class="w-full h-13 px-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" placeholder="***********">
        </div>

        <div class="flex flex-col gap-2">
            @if($errors->has('email'))
                <span class="text-red-400">{{ $errors->first('password') }}</span>
            @else
                <label for="password_confirmation" class="text-sm font-medium text-[#0A2843]">Подтвердите пароль</label>
            @endif
            <input id="password_confirmation" name="password_confirmation" type="password" class="w-full h-13 px-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" placeholder="***********">
        </div>

        <button class="w-full h-13.5 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-base font-semibold cursor-pointer mt-2.5 transition-colors">
            Зарегистрироваться
        </button>

        <div class="text-center text-[13px] text-neutral-500 mt-4">
            <span>Уже есть аккаунт? </span>
            <a href="{{ route('login') }}" class="text-primary hover:text-primary-hover font-semibold">Войти</a>
        </div>
    </form>
</div>
@endsection
