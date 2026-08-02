<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LugarController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [LugarController::class, 'index'])->name('lugares.index');
Route::get('/lugares/{id}', [LugarController::class, 'show'])->name('lugares.show');
Route::post('/contacto', [LugarController::class, 'contacto'])->name('contacto.send');