<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\KeywordController;

// 📌 Rutas para Tareas
Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::put('/tasks/{id}/toggle', [TaskController::class, 'toggle']);
Route::delete('/tasks/{id}', [TaskController::class, 'destroy']); // ✅ Eliminar tarea

// 📌 Rutas para Palabras Clave
Route::get('/keywords', [KeywordController::class, 'index']);
Route::post('/keywords', [KeywordController::class, 'store']);
Route::delete('/keywords/{id}', [KeywordController::class, 'destroy']); // ✅ Eliminar keyword
