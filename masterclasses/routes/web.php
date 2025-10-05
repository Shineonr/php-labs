<?php
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'showMainPage']);
Route::get('/category/{category}', [IndexController::class, 'showByCategory'])->name('masterclass.category');
Route::get('/workshops/{id}', [IndexController::class, 'showOneWorkshop'])->name('masterclass.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'visitor'])->group(function () {
    Route::get('/masterclass/{id}/register', [IndexController::class, 'showConfirmPage'])->name('register.confirm');
    Route::post('/masterclass/{id}/register', [IndexController::class, 'storeRegistration'])->name('register.store');
});

Route::middleware(['auth', 'master'])->group(function () {
    Route::get('/cabinet', [IndexController::class, 'showCabinet'])->name('masterclass.cabinet');
    Route::get('/add', [IndexController::class, 'addWorkshop'])->name('masterclass.add');
    Route::post('/workshops/store', [IndexController::class, 'storeWorkshop'])->name('masterclass.store');
    Route::get('/edit{id}', [IndexController::class, 'editWorkshop'])->name('masterclass.edit');
    Route::put('/{id}', [IndexController::class, 'updateWorkshop'])->name('masterclass.update');
    Route::get('/get/timeslots', [IndexController::class, 'getTimeSlots']);
});
require __DIR__.'/auth.php';
