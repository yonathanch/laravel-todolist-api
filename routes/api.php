<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;



Route::middleware('auth:sanctum')->group(function () {
    Route::post('/todos', [TodoController::class, 'store'])->middleware('can:create-todo'); //only creator can create todos
    Route::patch('/todos/{id}', [TodoController::class, 'update'])->middleware('can:update-todo'); //only editor can create todos
    Route::delete('/todos/{id}', [TodoController::class, 'destroy'])->middleware('can:delete-todo'); //only admin can delete todos
});

//get data all
Route::get('/todos', [TodoController::class, 'index']);

//get data
Route::get('/todos/{id}', [TodoController::class, 'show']);


Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});




