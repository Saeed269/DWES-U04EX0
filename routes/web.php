<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TascaController;
use App\Http\Controllers\CategoriaController;

Route::resource('tasques', TascaController::class)->parameters(['tasques' => 'tasca']);
Route::resource('categories', CategoriaController::class)->parameters(['categories' => 'categoria']);

Route::redirect('/', '/tasques');