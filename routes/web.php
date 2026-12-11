<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\CupWinnerController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/cup-winners');

// Breeze после входа и регистрации отправляет на маршрут «dashboard».
// Отдельной панели у нас нет, поэтому перенаправляем на список победителей.
Route::redirect('/dashboard', '/cup-winners')->name('dashboard');

// Только для вошедших пользователей (middleware auth: гостя отправит на /login)
Route::middleware('auth')->group(function () {
    // Добавление, редактирование и удаление объектов
    Route::resource('cup-winners', CupWinnerController::class)->except(['index', 'show']);

    // Только для администратора (проверка через Gate в контроллере).
    // withTrashed(): разрешает найти по id и мягко удалённый объект.
    Route::patch('/cup-winners/{cupWinner}/restore', [CupWinnerController::class, 'restore'])
        ->withTrashed()
        ->name('cup-winners.restore');
    Route::delete('/cup-winners/{cupWinner}/force', [CupWinnerController::class, 'forceDestroy'])
        ->withTrashed()
        ->name('cup-winners.force-destroy');

    // Удалённые объекты: что удалено, кем и когда (только администратор)
    Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');

    // Комментарии: добавить комментарий к объекту
    Route::post('/cup-winners/{cupWinner}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    // Пользователи и их объекты
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    // {user:username} — искать пользователя не по id, а по колонке username: /users/anna
    Route::get('/users/{user:username}', [UserController::class, 'show'])->name('users.show');

    // Лента: новые объекты друзей
    Route::get('/feed', [FeedController::class, 'index'])->name('feed');

    // Профиль: токены для REST API
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile/tokens', [ProfileController::class, 'storeToken'])->name('profile.tokens.store');
    Route::delete('/profile/tokens/{tokenId}', [ProfileController::class, 'destroyToken'])->name('profile.tokens.destroy');

    // Дружба: добавить в друзья и удалить из друзей
    Route::post('/users/{user:username}/friend', [FriendController::class, 'store'])->name('friends.store');
    Route::delete('/users/{user:username}/friend', [FriendController::class, 'destroy'])->name('friends.destroy');
});

// Просмотр списка и одного объекта доступен всем.
// Стоит ПОСЛЕ группы: иначе адрес /cup-winners/create принимался бы за show с id «create».
Route::resource('cup-winners', CupWinnerController::class)->only(['index', 'show']);

// Маршруты входа, регистрации, выхода и сброса пароля (созданы Breeze)
require __DIR__.'/auth.php';