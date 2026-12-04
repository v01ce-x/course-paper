<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\AuthorController as AdminAuthorController;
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
    Route::middleware('auth')->get('/', [ProfileController::class, 'index'])->name('profile');

    Route::middleware('auth')->get('/edit', [ProfileController::class, 'modal'])->name('profile.edit');
    Route::middleware('auth')->post('/edit', [ProfileController::class, 'edit'])->name('profile.edit.post');
});

// Вход
Route::middleware('guest')->get('/login', [AuthController::class, 'loginView'])->name('login');
Route::middleware('guest')->post('/login', [AuthController::class, 'login'])->name('login.post');

// Регистрация
Route::middleware('guest')->get('/register', [AuthController::class, 'registerView'])->name('register');
Route::middleware('guest')->post('/register', [AuthController::class, 'register'])->name('register.post');

// Выход
Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.index');

    // Управление книгами
    Route::get('/book', [AdminBookController::class, 'index'])->name('admin.books');
    Route::get('/book/create', [AdminBookController::class, 'create'])->name('admin.book.create');
    Route::post('/book/create', [AdminBookController::class, 'store'])->name('admin.book.store');
    Route::get('/book/{id}/edit', [AdminBookController::class, 'edit'])->name('admin.book.edit')->whereNumber('id');
    Route::post('/book/{id}/edit', [AdminBookController::class, 'update'])->name('admin.book.update')->whereNumber('id');
    Route::post('/book/{id}', [AdminBookController::class, 'delete'])->name('admin.book.delete')->whereNumber('id');

    // Управление комментариями
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('admin.reviews');
    Route::post('/reviews/{id}', [AdminReviewController::class, 'delete'])->name('admin.reviews.delete');

    // Кправление авторами
    Route::get('/authors', [AdminAuthorController::class, 'index'])->name('admin.authors');
    Route::post('/authors/create', [AdminAuthorController::class, 'create'])->name('admin.authors.create');
    Route::post('/authors/{id}', [AdminAuthorController::class, 'delete'])->name('admin.authors.delete');
});

// Страница 404 для несуществующих маршрутов
Route::fallback(function () {
    return response()->view('pages.errors.404', [], 404);
})->name('fallback');
