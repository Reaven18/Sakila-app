<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActorController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CityController;
use App\Models\City;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', function () {
    return view('register');
});
Route::get('/retrieve-pwd', function () {
    return view('retrieve-pwd');
});
Route::get('login',[LoginController::class, 'index']);

Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::get('/city', [CityController::class, 'index'])->name('city');
Route::post('/city/agregar', [CityController::class, 'store'])->name('city.store');
Route::post('/city/actualizar', [CityController::class, 'update'])->name('city.update');
Route::post('/city/eliminar', [CityController::class, 'destroy'])->name('city.destroy');

Route::get('/actors', [ActorController::class, 'index'])->name('actors');
Route::post('/actors/agregar', [ActorController::class, 'store'])->name('actors.store');
Route::post('/actors/actualizar', [ActorController::class, 'update'])->name('actors.update');
Route::post('/actors/eliminar', [ActorController::class, 'destroy'])->name('actors.destroy');

