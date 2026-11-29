<?php

use App\Http\Controllers\NavigatorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [NavigatorController::class, 'index'])->name('navigator.index');
Route::post('/locale', [NavigatorController::class, 'setLocale'])->name('navigator.locale.set');
Route::get('/locale/{lang}', [NavigatorController::class, 'switchLocale'])
    ->whereIn('lang', ['en', 'ru', 'tg'])
    ->name('navigator.locale.switch');
Route::post('/search', [NavigatorController::class, 'search'])->name('navigator.search');
Route::post('/search-voice', [NavigatorController::class, 'searchVoice'])->name('navigator.search-voice');
Route::post('/speak', [NavigatorController::class, 'speak'])->name('navigator.speak');
Route::get('/places', [NavigatorController::class, 'places'])->name('navigator.places');
Route::get('/history', [NavigatorController::class, 'history'])->name('navigator.history');
Route::get('/history/{searchQuery}', [NavigatorController::class, 'showHistory'])->name('navigator.history.show');
