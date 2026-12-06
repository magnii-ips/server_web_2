<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
Route::resource('articles.comments', CommentController::class)->shallow();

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

Route::get('/signin', [AuthController::class, 'create']);

Route::post('/signin', [AuthController::class, 'registration']);

Route::resource('articles', ArticleController::class);