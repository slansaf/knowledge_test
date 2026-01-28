<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TestController::class, 'showRegistrationForm'])->name('registration');
Route::post('/register', [TestController::class, 'register'])->name('register');
Route::get('/test', [TestController::class, 'startTest'])->name('test.start');
Route::post('/test/submit', [TestController::class, 'submitAnswer'])->name('test.submit');
Route::get('/results', [TestController::class, 'showResults'])->name('test.results');
Route::get('/previous-results', [TestController::class, 'showPreviousResults'])->name('test.previous-results');
Route::get('/statistics', [TestController::class, 'showStatistics'])->name('statistics');