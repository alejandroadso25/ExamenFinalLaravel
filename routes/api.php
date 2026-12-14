<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CuartelController;
use App\Http\Controllers\SoldierController;
use App\Http\Controllers\ServiceController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/cuartels', [CuartelController::class, 'indexCuartel']);
Route::post('/cuartels', [CuartelController::class, 'storeCuartel']);
Route::get('/cuartels/{cuartel}', [CuartelController::class, 'showCuartel']);
Route::put('/cuartels/{cuartel}', [CuartelController::class, 'updateCuartel']);
Route::patch('/cuartels/{cuartel}', [CuartelController::class, 'updateCuartel']);
Route::delete('/cuartels/{cuartel}', [CuartelController::class, 'destroyCuartel']);

Route::get('/soldiers', [SoldierController::class, 'indexSoldier']);
Route::post('/soldiers', [SoldierController::class, 'storeSoldier']);
Route::get('/soldiers/{soldier}', [SoldierController::class, 'showSoldier']);
Route::put('/soldiers/{soldier}', [SoldierController::class, 'updateSoldier']);
Route::patch('/soldiers/{soldier}', [SoldierController::class, 'updateSoldier']);
Route::delete('/soldiers/{soldier}', [SoldierController::class, 'destroySoldier']);

Route::get('/services', [ServiceController::class, 'indexService']);
Route::post('/services', [ServiceController::class, 'storeService']);
Route::get('/services/{service}', [ServiceController::class, 'showService']);
Route::put('/services/{service}', [ServiceController::class, 'updateService']);
Route::patch('/services/{service}', [ServiceController::class, 'updateService']);
Route::delete('/services/{service}', [ServiceController::class, 'destroyService']);
