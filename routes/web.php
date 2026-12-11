<?php

use App\Http\Controllers\CupWinnerController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/cup-winners');

// Breeze после входа и регистрации отправляет на маршрут «dashboard».
// Отдельной панели у нас нет, поэтому перенаправляем на список победителей.
Route::redirect('/dashboard', '/cup-winners')->name('dashboard');

Route::resource('cup-winners', CupWinnerController::class);

// Маршруты входа, регистрации, выхода и сброса пароля (созданы Breeze)
require __DIR__.'/auth.php';