<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/students',[\App\Http\Controllers\StudentController::class,'index']);
//http://127.0.0.1:8000/api/students

Route::get('/students/{id}', [\App\Http\Controllers\StudentController::class, 'show']);
//http://127.0.0.1:8000/api/число

Route::post('/students',[\App\Http\Controllers\StudentController::class,'store']);
//http://127.0.0.1:8000/api/students

Route::get('/createStudent', [\App\Http\Controllers\StudentController::class,'create']);
Route::put('/student/{id}',[\App\Http\Controllers\StudentController::class,'update']);
Route::delete('/student/{id}', [\App\Http\Controllers\StudentController::class,'destroy']);


