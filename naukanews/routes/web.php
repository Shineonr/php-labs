<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\AuthController;

Route::get('/', [IndexController::class, 'Index'])->name('mainpage');
Route::get('/statya/{statya_id}', [IndexController::class, 'Statya'])->name('statya');
Route::get('/rubrika/{rubrika_name}', [IndexController::class, 'Rubrika'])->name('rubrika');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/delete/statya/{id}', [IndexController::class, 'DeleteStatya'])->name('delete.statya');
    Route::get('/add', [IndexController::class, 'AddStatya'])->name('add.statya');
    Route::post('/add', [IndexController::class, 'StoreStatya'])->name('store.statya');
    Route::get('/add-rubric', [IndexController::class, 'AddRubric'])->name('add.rubric');
    Route::post('/add-rubric', [IndexController::class, 'StoreRubric'])->name('store.rubric');
});