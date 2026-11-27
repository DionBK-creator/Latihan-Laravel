<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodoController::class, 'index'])->name('todos.index');
Route::get('/create', [TodoController::class, 'create'])->name('todos.create');
Route::post('/store', [TodoController::class, 'store'])->name('todos.store');
Route::patch('/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
Route::delete('/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');
