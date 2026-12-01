@extends('layouts.app', ['title' => 'Войти в аккаунт - Кратко Читай'])

@section('content')
<div class="w-full max-w-120 mx-auto my-10 bg-white rounded-[20px] p-8 sm:p-11 shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-200">
    <h1 class="text-2xl font-bold text-center text-black mb-8">Войти в аккаунт</h1>

    <form class="flex flex-col gap-5" action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="flex flex-col gap-2">
            @if($errors->has('email'))
                <span class="text-red-400">{{ $errors->first('email') }}</span>
            @else
                <label for="email" class="text-sm font-medium text-[#0A2843]">Email</label>

            @endif
            <input name="email" id="email" type="email" autocomplete="off" class="w-full h-13 px-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" placeholder="example@gmail.com" value="{{ old('email') }}">
        </div>

        <div class="flex flex-col gap-2">
            <label for="password" class="text-sm font-medium text-[#0A2843]">Пароль</label>
            <input id="password" autocomplete="off" name="password" type="password" class="w-full h-13 px-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" placeholder="***********">
            <a href="{{ route('password.forgot') }}" class="self-end text-xs text-primary hover:text-primary-hover mt-1">Забыли пароль?</a>
        </div>

        <button class="w-full h-13.5 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-base font-semibold cursor-pointer mt-2.5 transition-colors">
            Войти
        </button>

        <div class="text-center text-[13px] text-neutral-500 mt-4">
            <span>Нет аккаунта? </span>
            <a href="{{ route('register') }}" class="text-primary hover:text-primary-hover font-semibold">Зарегистрироваться</a>
        </div>
    </form>
</div>
@endsection
