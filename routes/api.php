<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentController;


Route::get("/students", [StudentController::class, "getAll"]);
Route::get("students/{id}", [StudentController::class, "getOnce"]);
Route::post("/students", [StudentController::class, "register"]);
Route::put("/students/{id}", [StudentController::class, "update"]);
Route::delete("/students/{id}", [StudentController::class, "delete"]);
