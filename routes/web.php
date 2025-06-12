<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;

// Define all routes related to image gallery
Route::get('/', [ImageController::class, 'index'])->name('images.index');
Route::get('/create', [ImageController::class, 'create'])->name('images.create');
Route::post('/', [ImageController::class, 'store'])->name('images.store');
Route::get('/edit/{id}', [ImageController::class, 'edit'])->name('images.edit');
Route::post('/update/{id}', [ImageController::class, 'update'])->name('images.update');
Route::get('/delete/{id}', [ImageController::class, 'destroy'])->name('images.destroy');
