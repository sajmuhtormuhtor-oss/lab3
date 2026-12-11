<?php

use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\CupWinnerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Все адреса здесь начинаются с /api (например, /api/cup-winners).
// auth:api — запрос должен содержать заголовок Authorization: Bearer <токен Passport>.
// name('api.') — имена маршрутов api.cup-winners.index и т.д., чтобы они
// не совпали с именами веб-маршрутов (cup-winners.index) и не подменили их.
Route::middleware('auth:api')->name('api.')->group(function () {
    // Данные владельца токена
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Основная сущность: GET список, GET одна запись, POST добавить, PUT изменить
    Route::apiResource('cup-winners', CupWinnerController::class)
        ->only(['index', 'show', 'store', 'update']);

    // Вспомогательная сущность (комментарии): GET, POST, PUT
    Route::get('/comments', [CommentController::class, 'index']);
    Route::get('/comments/{comment}', [CommentController::class, 'show']);
    Route::post('/cup-winners/{cupWinner}/comments', [CommentController::class, 'store']);
    Route::put('/comments/{comment}', [CommentController::class, 'update']);
});