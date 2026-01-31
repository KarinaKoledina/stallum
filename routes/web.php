<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HorseController;
use App\Http\Controllers\StableStayController;

/*
|--------------------------------------------------------------------------
| Web Routes (STALLUM)
|--------------------------------------------------------------------------
| Ziel: klare, nachvollziehbare Struktur für die Bewertung.
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| Notes (overview)
|--------------------------------------------------------------------------
*/
Route::get('/notes', [HorseController::class, 'notesIndex'])
    ->name('notes.index');

/*
|--------------------------------------------------------------------------
| Horses (CRUD)
|--------------------------------------------------------------------------
*/
Route::resource('horses', HorseController::class);

/*
|--------------------------------------------------------------------------
| Horses: notes (per horse)
|--------------------------------------------------------------------------
*/
Route::get('/horses/{horse}/notes', [HorseController::class, 'editNotes'])
    ->name('horses.notes.edit');

Route::post('/horses/{horse}/notes', [HorseController::class, 'storeNote'])
    ->name('horses.notes.store');

Route::delete('/horses/{horse}/notes/{note}', [HorseController::class, 'destroyNote'])
    ->name('horses.notes.destroy');

/*
|--------------------------------------------------------------------------
| Horses: report (per horse)
|--------------------------------------------------------------------------
*/
Route::get('/horses/{horse}/report', [HorseController::class, 'report'])
    ->name('horses.report');

/*
|--------------------------------------------------------------------------
| Stays: start / end (per horse)
|--------------------------------------------------------------------------
*/
Route::post('/horses/{horse}/stays/start', [StableStayController::class, 'start'])
    ->name('stays.start');

Route::post('/horses/{horse}/stays/end', [StableStayController::class, 'end'])
    ->name('stays.end');

/*
|--------------------------------------------------------------------------
| Stays (overview + create)
|--------------------------------------------------------------------------
*/
Route::resource('stays', StableStayController::class)->only([
    'index',
    'create',
    'store',
]);

/*
|--------------------------------------------------------------------------
| Optional / internal pages
|--------------------------------------------------------------------------
| Nur aktiv lassen, wenn die View wirklich existiert.
| Route::view('/space', 'space')->name('space');
|--------------------------------------------------------------------------
*/
