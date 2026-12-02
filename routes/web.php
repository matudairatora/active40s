<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MealRecordController;
use App\Http\Controllers\ExerciseRecordController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [RecordController::class, 'index'])->name('dashboard');
    Route::post('/records', [RecordController::class, 'store'])->name('records.store');
    Route::delete('/records/{record}', [RecordController::class, 'destroy'])->name('records.destroy');
    Route::get('/body', [RecordController::class, 'body'])->name('body');

    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    Route::get('/calendar/{date}', [CalendarController::class, 'show'])->name('calendar.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/calorie-profile', [UserProfileController::class, 'edit'])->name('calorie.profile.edit');
    Route::put('/calorie-profile', [UserProfileController::class, 'update'])->name('calorie.profile.update');
    Route::get('/meals', [MealRecordController::class, 'index'])->name('meals.index');
    Route::post('/meals', [MealRecordController::class, 'store'])->name('meals.store');
    Route::delete('/meals/{mealRecord}', [MealRecordController::class, 'destroy'])->name('meals.destroy');
    Route::get('/exercises', [ExerciseRecordController::class, 'index'])->name('exercises.index');
    Route::post('/exercises', [ExerciseRecordController::class, 'store'])->name('exercises.store');
    Route::delete('/exercises/{exerciseRecord}', [ExerciseRecordController::class, 'destroy'])->name('exercises.destroy');
});


require __DIR__.'/auth.php';