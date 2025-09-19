<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RelativesController;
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

Route::post('/register', [AuthController::class, 'newUser']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
});

Route::prefix('employee')->middleware('auth:api')->group(function () {
    Route::get('/', [EmployeeController::class, 'selectAll']);
    Route::post('/', [EmployeeController::class, 'newEmploye']);
    Route::get('/{id}', [EmployeeController::class, 'selectEmploye']);
    Route::put('/{id}', [EmployeeController::class, 'updateEmploye']);
    Route::delete('/{id}', [EmployeeController::class, 'deleteEmploye']);
});

Route::prefix('relative')->middleware('auth:api')->group(function () {
    Route::get('/', [RelativesController::class, 'selectAll']);
    Route::post('/', [RelativesController::class, 'newRelative']);
    Route::get('/{id}', [RelativesController::class, 'selectRelative']);
    Route::put('/{id}', [RelativesController::class, 'updateRelative']);
    Route::patch('/{id}', [RelativesController::class, 'updateRelative']);
    Route::delete('/{id}', [RelativesController::class, 'deleteRelative']);
});
