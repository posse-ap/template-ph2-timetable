<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimetableEntryController;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/entries', [TimetableEntryController::class, 'index'])
    ->name('entries.index');

Route::get('/entries/create', [TimetableEntryController::class, 'create'])
    ->name('entries.create');

Route::post('/entries', [TimetableEntryController::class, 'store'])
    ->name('entries.store');

    Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');

    Route::post('/courses/{course}', [CourseController::class, 'store'])
    ->name('courses.store');

    Route::delete('/entries/{entry}', [TimetableEntryController::class, 'destroy'])
    ->name('entries.destroy');