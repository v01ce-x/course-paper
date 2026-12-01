<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('books')->group(function () {
    Route::get('/', [BookController::class, 'index'])->name('home');

    Route::middleware('auth')->get('/favourites', [BookController::class, 'favourites'])->name('favourites');
    Route::middleware('auth')->post('/favourites/{id}', [BookController::class, 'toggleFavourite'])->name('favourites.post')->whereNumber('id');

    Route::middleware('auth')->get('/read', [BookController::class, 'readBooks'])->name('user-read');

    Route::get('/{id}', [BookController::class, 'show'])->name('book.show')->whereNumber('id');

    Route::get('/{id}/reviews', [ReviewController::class, 'reviews'])->name('reviews')->whereNumber('id');
    Route::middleware('auth')->get('/{id}/reviews/create', [ReviewController::class, 'createModal'])->name('review.create.modal')->whereNumber('id');
    Route::middleware('auth')->post('/{id}/reviews/create', [ReviewController::class, 'create'])->name('review.create')->whereNumber('id');

    Route::get('/{id}/degree', [BookController::class, 'degreeDetail'])->name('book.degree-detail')->whereNumber('id');
    Route::get('/{id}/reading', [BookController::class, 'reading'])->name('book.read')->whereNumber('id');
    Route::post('/{id}/read', [BookController::class, 'markAsRead'])->name('book.read.post')->whereNumber('id');
});

Route::prefix('profile')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('profile');

    Route::middleware('auth')->get('/edit', [ProfileController::class, 'modal'])->name('profile.edit');
    Route::middleware('auth')->post('/edit', [ProfileController::class, 'edit'])->name('profile.edit.post');
});

// 10. Вход
Route::middleware('guest')->get('/login', [AuthController::class, 'loginView'])->name('login');
Route::middleware('guest')->post('/login', [AuthController::class, 'login'])->name('login.post');

// 11. Регистрация
Route::middleware('guest')->get('/register', [AuthController::class, 'registerView'])->name('register');
Route::middleware('guest')->post('/register', [AuthController::class, 'register'])->name('register.post');

// 12. Выход
Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

// 13. Запрос на сброс пароля (ввод email)
Route::middleware('guest')->get('/forgot-password', function () {
    return view('pages.auth.forgot-password');
})->name('password.forgot');

// 14. Ввод кода подтверждения
Route::middleware('guest')->get('/password-verify', function () {
    return view('pages.auth.entering-mail');
})->name('password.verify');

// 15. Новый пароль
Route::middleware('guest')->get('/password-reset', function () {
    return view('pages.auth.reset-password');
})->name('password.reset');

// ==========================================
// 16-19. Панель Администратора (Экраны Админа)
// ==========================================
Route::prefix('admin')->group(function () {
    // Список книг администратора
    Route::get('/book', function () {
        return view('pages.admin.books');
    })->name('admin.book');

    // Редактирование страниц книги
    Route::get('/book/pages', function () {
        return view('pages.admin.book-pages');
    })->name('admin.book.edit-pages');

    // Удаление книги
    Route::get('/book/delete', function () {
        return view('pages.admin.book-delete');
    })->name('admin.book.delete');

    // Управление комментариями (создание, удаление)
    Route::get('/comments', function () {
        return view('pages.admin.comments');
    })->name('admin.comments');
});
