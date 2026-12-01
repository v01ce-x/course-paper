@extends('layouts.app', ['title' => 'Ввод кода - Кратко Читай'])

@section('content')
<div class="max-w-110 mx-auto my-10 bg-white rounded-[20px] p-8 sm:p-9 shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-200 relative">
    <a href="{{ route('password.forgot') }}" class="inline-flex items-center gap-1.5 text-[13px] text-neutral-500 hover:text-neutral-700 mb-5 transition-colors">
        <img src="{{ asset('images/figma/arrow_back.svg') }}" alt="" class="w-4 h-4">
        <span>Назад</span>
    </a>

    <h1 class="text-xl font-bold text-black mb-6 text-center">Восстановление доступа</h1>

    <form class="flex flex-col gap-5" action="{{ route('password.reset') }}" method="GET">
        <div class="flex flex-col gap-2">
            <label class="text-sm font-medium text-[#0A2843]">Ваш email</label>
            <input type="email" class="w-full h-13 px-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" value="grishakover@gmail.com">
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-sm font-medium text-[#0A2843]">Код из письма</label>
            <input type="text" class="w-full h-13 px-4 border border-gray-200 rounded-[10px] text-sm text-black outline-none transition-colors bg-[#FAFAFA]" placeholder="Введите код">
        </div>

        <button class="w-full h-13.5 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-base font-semibold cursor-pointer mt-2.5 transition-colors">
            Далее
        </button>

        <a href="{{ route('password.verify') }}" class="w-full h-12.5 border border-gray-200 rounded-[10px] flex items-center justify-center text-[15px] font-medium text-[#555555] bg-[#FAFAFA] hover:bg-[#F0F0F0] mt-3 transition-colors no-underline">
            Отправить письмо повторно
        </a>
    </form>
</div>
@endsection
