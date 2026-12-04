@extends('layouts.app', ['title' => 'Создать аккаунт - Кратко Читай'])

@section('content')
<div class="w-full max-w-120 mx-auto my-4 sm:my-10 bg-white dark:bg-[#161926] rounded-[20px] p-6 sm:p-11 shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-200 dark:border-neutral-800 transition-colors">
    <h1 class="text-xl sm:text-2xl font-bold text-center text-black dark:text-white mb-6 sm:mb-8">Создать аккаунт</h1>

    <form class="flex flex-col gap-5" action="{{ route('register.post') }}" method="POST">
        @csrf

        <div class="flex flex-col gap-2">
            @if($errors->has('FIO'))
                <span class="text-red-400">{{ $errors->first('FIO') }}</span>
            @else
                <label for="FIO" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">ФИО</label>
            @endif
            <input name="FIO" id="FIO" type="text" autocomplete="off" class="w-full h-13 px-4 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70" placeholder="Введите ваше имя" value="{{ old('FIO') }}">
        </div>

        <div class="flex flex-col gap-2">
            @if($errors->has('email'))
                <span class="text-red-400">{{ $errors->first('email') }}</span>
            @else
                <label for="email" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Почта</label>
            @endif
            <input name="email" id="email" type="email" autocomplete="off" class="w-full h-13 px-4 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70" placeholder="example@gmail.com" value="{{ old('email') }}">
        </div>

        <div class="flex flex-col gap-2">
            <label for="password" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Пароль</label>
            <input name="password" id="password" type="password" autocomplete="off" class="w-full h-13 px-4 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70" placeholder="***********">
        </div>

        <div class="flex flex-col gap-2">
            @if($errors->has('email'))
                <span class="text-red-400">{{ $errors->first('password') }}</span>
            @else
                <label for="password_confirmation" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Подтвердите пароль</label>
            @endif
            <input id="password_confirmation" name="password_confirmation" type="password" class="w-full h-13 px-4 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70" placeholder="***********">
        </div>

        <button class="w-full h-13.5 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-base font-semibold cursor-pointer mt-2.5 transition-colors">
            Зарегистрироваться
        </button>

        <div class="text-center text-[13px] text-neutral-500 dark:text-neutral-400 mt-4">
            <span>Уже есть аккаунт? </span>
            <a href="{{ route('login') }}" class="text-primary dark:text-[#A99BFF] hover:text-primary-hover font-semibold">Войти</a>
        </div>
    </form>
</div>
@endsection
