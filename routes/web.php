<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudentController::class, 'index'])
    ->name('students.index');

Route::post('/students/search', [StudentController::class, 'search'])
    ->name('students.search');

Route::get('/students/results', [StudentController::class, 'results'])
    ->name('students.results');
