<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class,'portfolio'])->name('home');
Route::post('contact', [MessageController::class,'store'])->middleware('throttle:5,1');

Route::middleware(['auth','can:manage-portfolio'])->group(function () {
    Route::inertia('dashboard','Dashboard')->name('dashboard');
    Route::resource('projects',ProjectController::class)->only(['index','store','update','destroy']);
    Route::get('inbox', [MessageController::class,'index'])->name('inbox');
    Route::patch('inbox/{message}', [MessageController::class,'read']);
});

require __DIR__.'/settings.php';
