<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimetableEntryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/entries', [TimetableEntryController::class, 'index']);