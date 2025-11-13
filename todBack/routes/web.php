<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\tacheControleur;
use App\Http\Controllers\RegisterController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');


Route::get('/admin', function () { return view('livewire.tache-component');});
Route::get('/register',function(){return view('auth/register');})->name('register');
Route::get('/connexion',function(){return view('auth/connexion');})->name('connexion');
Route::post('/nouveauAdmin', [RegisterController::class, 'register'])->name('nouveauAdmin');
Route::post('/login', [RegisterController::class, 'login'])->name('login');
Route::get('/users-data', [UserController::class, 'getUsers'])->name('users.data');
