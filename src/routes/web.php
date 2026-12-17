<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimetableEntryController;

Route::get('/entries', [TimetableEntryController::class, 'index']);
Route::get('/entries/{id}/edit', [TimetableEntryController::class, 'edit']);
Route::put('/entries/{id}', [TimetableEntryController::class, 'update']);
Route::delete('/entries/{id}', [TimetableEntryController::class, 'destroy']);
Route::get('/entries/create', [TimetableEntryController::class, 'create']);
Route::post('/entries', [TimetableEntryController::class, 'store']);