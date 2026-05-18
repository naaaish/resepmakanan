<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;

Route::get('/', [RecipeController::class, 'home'])->name('recipes.home');

Route::get('/recipes/{slug}', [RecipeController::class, 'detail'])
    ->name('recipes.detail');