<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/dashboard', [WeatherController::class, 'getDashboardData']);
Route::post('/api/reports', [WeatherController::class, 'submitReport']);
Route::post('/api/tasks', [WeatherController::class, 'submitTask']);
Route::post('/api/tasks/{id}/join', [WeatherController::class, 'joinTask']);

