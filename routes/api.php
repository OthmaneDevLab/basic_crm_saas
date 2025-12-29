<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\LeadController;
use App\Http\Controllers\API\DashboardController;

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
Route::prefix('v1')->group(function(){
    Route::post('/register', [AuthController::class,'register']);
    Route::post('/login', [AuthController::class,'login']);

});
Route::middleware('auth:sanctum')->group(function(){
    Route::apiResource('leads', LeadController::class);


    Route::delete('leads/{id}', [LeadController::class,'destroy'])
         ->middleware('role:admin');



});
Route::middleware(['auth:sanctum'])->group(function(){
    Route::get('dashboard', [DashboardController::class,'index']);
});

Route::middleware(['auth:sanctum', 'check.leads.limit'])->group(function () {
    Route::post('/leads', [LeadController::class, 'store']);
});

