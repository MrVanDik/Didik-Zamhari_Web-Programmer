<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenitipanController;

Route::get('/animal-boardings', [PenitipanController::class, 'index']);
Route::get('/animal-boardings/jenis-options', [PenitipanController::class, 'getJenisOptions']);
Route::post('/animal-boardings', [PenitipanController::class, 'store']);
Route::get('/animal-boardings/{id}', [PenitipanController::class, 'show']);
Route::put('/animal-boardings/{id}', [PenitipanController::class, 'update']);
Route::delete('/animal-boardings/{id}', [PenitipanController::class, 'destroy']);