<?php

use App\Http\Controllers\CupWinnerController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/cup-winners');

Route::resource('cup-winners', CupWinnerController::class)
    ->only(['index', 'show', 'destroy']);