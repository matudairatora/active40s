<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get("/", function () { return redirect()->route("dashboard"); });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

use App\Http\Controllers\RecordController;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [RecordController::class, 'index'])->name('dashboard');
    Route::post('/records', [RecordController::class, 'store'])->name('records.store');
});

Route::middleware('auth')->delete('/records/{record}', [RecordController::class, 'destroy'])->name('records.destroy');

Route::middleware('auth')->group(function () {
    Route::get('/calendar', [App\Http\Controllers\CalendarController::class, 'index'])->name('calendar');
    Route::get('/calendar/{date}', [App\Http\Controllers\CalendarController::class, 'show'])->name('calendar.show');
});
Route::get('/', function () { return redirect()->route('dashboard'); });
