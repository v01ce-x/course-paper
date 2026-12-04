@extends('layouts.app', ['title' => 'Редактирование профиля - Кратко Читай'])

@section('content')
    <div class="max-w-120 mx-auto my-3 sm:my-7 bg-white dark:bg-[#161926] rounded-[20px] p-6 sm:p-10 shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-200 dark:border-neutral-800 transition-colors">
        <h1 class="text-xl sm:text-2xl font-bold text-center mb-6 sm:mb-7 text-black dark:text-white">Редактирование</h1>

        <form class="flex flex-col gap-5" action="{{ route('profile.edit.post') }}" method="POST">
            @csrf

            <div class="flex flex-col gap-2">
                <label for="FIO" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">ФИО</label>
                <input type="text" id="FIO" name="FIO" class="w-full h-13 px-4 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70" placeholder="Введите ваше имя" value="{{ old('FIO', $user->FIO) }}">

                @error('FIO')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="phone" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Номер телефона</label>
                <input type="tel" id="phone" name="phone" inputmode="tel" autocomplete="tel" class="w-full h-13 px-4 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70" placeholder="+7 (999) 000-00-00" value="{{ old('phone', $user->phone) }}">

                @error('phone')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <button class="w-full h-13.5 bg-primary hover:bg-primary-hover text-white rounded-[10px] text-base font-semibold cursor-pointer mt-2.5 transition-colors">
                Отредактировать
            </button>

            <div class="text-center text-[13px] text-neutral-500 dark:text-neutral-400 mt-4">
                <a href="{{ route('profile') }}" class="inline-flex items-center gap-1.5 text-primary dark:text-[#A99BFF] hover:text-primary-hover font-semibold">
                    <x-ui.icon name="arrow_left" class="w-4 h-4" />
                    <span>Вернуться в профиль</span>
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const phoneInput = document.getElementById('phone');
            if (!phoneInput) return;

            function normalizeDigits(raw) {
                let digits = raw.replace(/\D/g, '');
                if (!digits) return { digits: '', prependedSeven: false };

                let prependedSeven = false;
                if (digits[0] === '8') {
                    digits = '7' + digits.slice(1);
                } else if (digits[0] !== '7') {
                    digits = '7' + digits;
                    prependedSeven = true;
                }

                return {
                    digits: digits.slice(0, 11),
                    prependedSeven,
                };
            }

            function formatDigits(digits) {
                if (!digits) return '';

                let res = '+' + digits[0];
                if (digits.length > 1) res += ' (' + digits.slice(1, 4);
                if (digits.length > 4) res += ') ' + digits.slice(4, 7);
                if (digits.length > 7) res += '-' + digits.slice(7, 9);
                if (digits.length > 9) res += '-' + digits.slice(9, 11);

                return res;
            }

            function getCursorPosByDigitCount(formatted, digitCount) {
                if (digitCount <= 0) return 0;

                let count = 0;
                for (let i = 0; i < formatted.length; i++) {
                    if (/\d/.test(formatted[i])) {
                        count++;
                        if (count === digitCount) {
                            return i + 1;
                        }
                    }
                }
                return formatted.length;
            }

            function applyMask(raw, cursorPos = null) {
                const { digits, prependedSeven } = normalizeDigits(raw);
                const formatted = formatDigits(digits);

                phoneInput.value = formatted;

                if (cursorPos !== null && document.activeElement === phoneInput) {
                    const rawDigitsBefore = raw.slice(0, cursorPos).replace(/\D/g, '').length;
                    const targetDigits = prependedSeven ? rawDigitsBefore + 1 : rawDigitsBefore;
                    const nextPos = getCursorPosByDigitCount(formatted, targetDigits);
                    phoneInput.setSelectionRange(nextPos, nextPos);
                }
            }

            function updateAfterDeletion(raw, targetDigits) {
                const { digits } = normalizeDigits(raw);
                const formatted = formatDigits(digits);
                phoneInput.value = formatted;

                const nextPos = getCursorPosByDigitCount(formatted, targetDigits);
                phoneInput.setSelectionRange(nextPos, nextPos);
            }

            phoneInput.addEventListener('keydown', (e) => {
                if (e.key !== 'Backspace' && e.key !== 'Delete') return;

                const start = phoneInput.selectionStart;
                const end = phoneInput.selectionEnd;
                if (start === null || start !== end) return;

                const val = phoneInput.value;

                if (e.key === 'Backspace' && start > 0 && /\D/.test(val[start - 1])) {
                    e.preventDefault();
                    let digitIndex = -1;
                    let digitsBefore = 0;
                    for (let i = 0; i < start; i++) {
                        if (/\d/.test(val[i])) {
                            digitIndex = i;
                            digitsBefore++;
                        }
                    }

                    if (digitIndex === -1 || (digitsBefore <= 1 && val.replace(/\D/g, '').length <= 1)) {
                        phoneInput.value = '';
                        phoneInput.setSelectionRange(0, 0);
                        return;
                    }

                    updateAfterDeletion(
                        val.slice(0, digitIndex) + val.slice(digitIndex + 1),
                        Math.max(0, digitsBefore - 1)
                    );
                } else if (e.key === 'Delete' && start < val.length && /\D/.test(val[start])) {
                    e.preventDefault();
                    let digitIndex = -1;
                    for (let i = start; i < val.length; i++) {
                        if (/\d/.test(val[i])) {
                            digitIndex = i;
                            break;
                        }
                    }

                    if (digitIndex === -1) return;

                    const digitsBefore = val.slice(0, start).replace(/\D/g, '').length;
                    updateAfterDeletion(
                        val.slice(0, digitIndex) + val.slice(digitIndex + 1),
                        digitsBefore
                    );
                }
            });

            phoneInput.addEventListener('input', () => {
                applyMask(phoneInput.value, phoneInput.selectionStart);
            });

            phoneInput.addEventListener('paste', (e) => {
                const pasted = (e.clipboardData || window.clipboardData)?.getData('text') || '';
                const start = phoneInput.selectionStart ?? 0;
                const end = phoneInput.selectionEnd ?? 0;
                const current = phoneInput.value;

                const pastedDigits = pasted.replace(/\D/g, '');
                if (pastedDigits.length >= 10 || (start === 0 && end === current.length)) {
                    e.preventDefault();
                    applyMask(pasted, pasted.length);
                }
            });

            if (phoneInput.value) {
                applyMask(phoneInput.value);
            }
        });
    </script>
@endsection
