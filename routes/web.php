<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::get('/', [ItemController::class, 'index'])->name('items.index');

Route::post('/items/add-random', [ItemController::class, 'addRandom'])->name('items.addRandom');

Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');