<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', [TaskController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/tasks/create',        [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks',              [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{id}/edit',     [TaskController::class, 'edit'])->name('tasks.edit');
    Route::post('/tasks/{id}/update',  [TaskController::class, 'update'])->name('tasks.update');
    Route::get('/tasks/{id}/delete',   [TaskController::class, 'confirmDelete'])->name('tasks.delete');
    Route::post('/tasks/{id}/destroy', [TaskController::class, 'destroy'])->name('tasks.destroy');
});

require __DIR__.'/auth.php';
