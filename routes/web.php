<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/notifications/{notification}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');
});

Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/galery/{id}', [MainController::class, 'galery'])->name('galery');

Route::get('/about', function () {
    return view('about');
});

Route::get('/contacts', function () {
    $contacts = [
        ['title' => 'Адрес', 'value' => 'г. Москва, ул.Шпатель, д. 322'],
        ['title' => 'Телефон', 'value' => '+7 (999) 067-67-67'],
        ['title' => 'Email', 'value' => 'info@example.com'],
        ['title' => 'Режим работы', 'value' => 'Пн-Пт, 9:00-18:00'],
    ];

    return view('contacts', ['contacts' => $contacts]);
});

Route::get('/signin', [AuthController::class, 'create'])->name('register');
Route::redirect('/register', '/signin');
Route::post('/signin', [AuthController::class, 'registration'])->name('register.store');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('articles', ArticleController::class)->except(['index', 'show']);
    Route::resource('articles.comments', CommentController::class)
        ->shallow()
        ->except(['index', 'show']);

    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    Route::prefix('moderation/comments')->name('moderation.comments.')->group(function () {
        Route::get('/', [CommentController::class, 'moderationIndex'])->name('index');
        Route::patch('/{comment}/approve', [CommentController::class, 'approve'])->name('approve');
        Route::delete('/{comment}/reject', [CommentController::class, 'reject'])->name('reject');
    });
});

Route::resource('articles', ArticleController::class)->only(['index']);
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->middleware('log.article.view')
    ->name('articles.show');

Route::resource('articles.comments', CommentController::class)
    ->shallow()
    ->only(['index', 'show']);