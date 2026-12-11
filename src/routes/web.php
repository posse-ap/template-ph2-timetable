<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\TimetableEntryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/timetable', [TimetableController::class, 'index'])->name('timetable.index');
Route::get('/entries', [TimetableEntryController::class, 'index'])->name('entries.index');
Route::get('/entries/create', [TimetableEntryController::class, 'create'])->name('entries.create');
Route::post('/entries', [TimetableEntryController::class, 'store'])->name('entries.store');
Route::get('/entries/{id}/edit', [TimetableEntryController::class, 'edit'])->whereNumber('id')->name('entries.edit');
Route::put('/entries/{id}', [TimetableEntryController::class, 'update'])->whereNumber('id')->name('entries.update');
Route::delete('/entries/{id}', [TimetableEntryController::class, 'destroy'])->whereNumber('id')->name('entries.destroy');
