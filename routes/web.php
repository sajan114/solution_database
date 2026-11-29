<?php

use App\Http\Controllers\ProblemController;
use App\Http\Controllers\SolutionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ProductController;


Route::get('/', [ProblemController::class, 'index']);
Route::resource('problems', ProblemController::class);

Route::resource('solutions', SolutionController::class);
Route::resource('tags', TagController::class);
Route::resource('products', ProductController::class);