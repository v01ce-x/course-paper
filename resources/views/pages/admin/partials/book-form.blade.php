@php
    $currentBook = $book ?? null;
    $currentDegrees = $degrees ?? collect();
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
    @csrf

    {{-- Основные параметры книги --}}
    <div>
        <h2 class="text-lg font-semibold text-text-main dark:text-white pb-3 mb-4 border-b border-border-subtle dark:border-neutral-800">
            Основная информация
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="flex flex-col gap-2 md:col-span-2">
                <label for="title" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Название книги</label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    required
                    value="{{ old('title', $currentBook?->title) }}"
                    class="w-full h-11 px-3.5 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70"
                    placeholder="Введите название книги"
                >
                @error('title')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between gap-2">
                    <label for="author_id" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Автор</label>
                    <a href="{{ route('admin.authors') }}" class="text-xs font-medium text-primary dark:text-[#A99BFF] hover:underline">+ Добавить автора</a>
                </div>
                <select
                    id="author_id"
                    name="author_id"
                    required
                    class="w-full h-11 px-3.5 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white outline-none transition-colors bg-white dark:bg-neutral-900"
                >
                    <option value="">Выберите автора</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}" @selected(old('author_id', $currentBook?->author_id) == $author->id)>
                            {{ trim($author->last_name . ' ' . $author->first_name . ' ' . $author->middle_name) }}
                        </option>
                    @endforeach
                </select>
                @error('author_id')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="genre_id" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Жанр</label>
                <select
                    id="genre_id"
                    name="genre_id"
                    required
                    class="w-full h-11 px-3.5 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white outline-none transition-colors bg-white dark:bg-neutral-900"
                >
                    <option value="">Выберите жанр</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->id }}" @selected(old('genre_id', $currentBook?->genre_id) == $genre->id)>
                            {{ $genre->genre }}
                        </option>
                    @endforeach
                </select>
                @error('genre_id')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-2 md:col-span-2">
                <label for="description" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Описание книги</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    maxlength="255"
                    required
                    class="w-full p-3.5 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70 resize-y leading-relaxed"
                    placeholder="Краткая аннотация книги (до 255 символов)..."
                >{{ old('description', $currentBook?->description) }}</textarea>
                @error('description')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-2 md:col-span-2">
                <label for="img" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">Обложка книги</label>
                @if ($currentBook?->img)
                    <div class="flex items-center flex-wrap gap-3 mb-1">
                        <img src="{{ asset($currentBook->img) }}" alt="{{ $currentBook->title }}" class="w-12 h-16 object-cover rounded-[6px] shadow-[0_2px_4px_rgba(0,0,0,0.1)] shrink-0">
                        <span class="text-xs text-neutral-500 dark:text-neutral-400">Текущая обложка (выберите новый файл для замены)</span>
                    </div>
                @endif
                <input
                    id="img"
                    name="img"
                    type="file"
                    accept="image/*"
                    @if (!$currentBook) required @endif
                    class="w-full min-w-0 max-w-full p-2.5 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-xs sm:text-sm text-neutral-600 dark:text-neutral-300 bg-[#FAFAFA] dark:bg-neutral-900/70 file:mr-3 sm:file:mr-4 file:py-1.5 file:px-3 file:rounded-[6px] file:border-0 file:text-xs file:font-semibold file:bg-primary-light dark:file:bg-primary/20 file:text-primary dark:file:text-[#A99BFF] cursor-pointer"
                >
                @error('img')
                    <span class="text-xs text-red-500">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>

    {{-- Степени подробности пересказа --}}
    <div>
        <h2 class="text-lg font-semibold text-text-main dark:text-white pb-3 mb-4 border-b border-border-subtle dark:border-neutral-800">
            Степени подробности пересказа
        </h2>

        <div class="flex flex-col gap-4">
            @foreach ([
                ['id' => 'degree_short', 'status' => 'Краткая', 'rows' => 4, 'placeholder' => 'Текст краткого содержания...'],
                ['id' => 'degree_standard', 'status' => 'Стандартная', 'rows' => 5, 'placeholder' => 'Текст стандартного пересказа...'],
                ['id' => 'degree_extended', 'status' => 'Расширенная', 'rows' => 6, 'placeholder' => 'Текст расширенного пересказа...'],
            ] as $degreeField)
                <div class="flex flex-col gap-2">
                    <label for="{{ $degreeField['id'] }}" class="text-sm font-medium text-[#0A2843] dark:text-neutral-200">{{ $degreeField['status'] }}</label>
                    <textarea
                        id="{{ $degreeField['id'] }}"
                        name="degrees[{{ $degreeField['status'] }}]"
                        rows="{{ $degreeField['rows'] }}"
                        required
                        class="w-full p-3.5 border border-gray-200 dark:border-neutral-700 rounded-[10px] text-sm text-black dark:text-white placeholder:text-gray-400 dark:placeholder:text-neutral-500 outline-none transition-colors bg-[#FAFAFA] dark:bg-neutral-900/70 resize-y leading-relaxed"
                        placeholder="{{ $degreeField['placeholder'] }}"
                    >{{ old('degrees.' . $degreeField['status'], $currentDegrees->get($degreeField['status'])) }}</textarea>
                    @error('degrees.' . $degreeField['status'])
                        <span class="text-xs text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-4 border-t border-border-subtle dark:border-neutral-800">
        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold rounded-[10px] bg-primary text-white hover:bg-primary-hover transition-colors cursor-pointer">
            {{ $submitLabel }}
        </button>
        <a href="{{ route('admin.books') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold rounded-[10px] border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-text-main dark:text-neutral-200 hover:bg-[#F8F9FA] dark:hover:bg-neutral-700 transition-colors">
            Отмена
        </a>
    </div>
</form>
