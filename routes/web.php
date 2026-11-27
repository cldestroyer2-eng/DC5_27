<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});



Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/catalog', function () {
    return Inertia::render('Catalog');
})->middleware(['auth', 'verified'])->name('catalog');
    
Route::get('/enrollment', function () {
    return Inertia::render('Enrollment/Index');
})->middleware(['auth', 'verified'])->name('enrollment');

Route::get('/students', function () {
    return Inertia::render('Students/Index');
})->middleware(['auth', 'verified'])->name('students');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/reach-us', function () {
    return Inertia::render('ReachUs');
})->name('reach-us');

require __DIR__.'/auth.php';
