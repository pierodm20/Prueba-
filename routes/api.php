<?php

use App\Http\Controllers\Api\AuthorController;
use App\Http\Controllers\Api\BookController;
use Illuminate\Support\Facades\Route;

Route::get('authors', [AuthorController::class, 'listar']);
Route::get('authors/{id}', [AuthorController::class, 'obtener']);
Route::post('authors', [AuthorController::class, 'crear']);
Route::put('authors/{id}', [AuthorController::class, 'actualizar']);
Route::delete('authors/{id}', [AuthorController::class, 'eliminar']);
