<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\JournalController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/research', [ResearchController::class, 'index'])->name('research.index');

Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');

// Admin Routes for Research Management
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/research', [ResearchController::class, 'admin_index'])->name('research.index');
    Route::get('/research/create', [ResearchController::class, 'create'])->name('research.create');
    Route::post('/research', [ResearchController::class, 'store'])->name('research.store');
    Route::get('/research/{research}/edit', [ResearchController::class, 'edit'])->name('research.edit');
    Route::patch('/research/{research}', [ResearchController::class, 'update'])->name('research.update');
    Route::delete('/research/{research}', [ResearchController::class, 'destroy'])->name('research.destroy');
});


require __DIR__.'/auth.php';
