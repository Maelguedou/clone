<?php

use App\Http\Controllers\MealController;
use Illuminate\Support\Facades\Route;


Route::get('/',[MealController::class,'create']);
Route::post('/',[MealController::class,'store'])->name('create');
Route::get('/index',[MealController::class,'index'])->name('index');