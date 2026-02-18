<?php

// memanggil controller
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\ExternalDataController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


// API Crud Test
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('api.token')->get('/profile', function(){
    return response()->json([
        'status' => true,
        'message' => 'Berhasil akses endpoint protected',
        'user' => auth()->user()
    ]);
});
Route::middleware('api.token')->group(function () {
    // API CRUD User login
    Route::apiResource('users', UserController::class);

    // API Data Eksternal
    Route::get('/search/name/{name}', [ExternalDataController::class, 'searchByName']);
    Route::get('/search/nim/{nim}', [ExternalDataController::class, 'searchByNim']);
    Route::get('/search/ymd/{ymd}', [ExternalDataController::class, 'searchByYmd']);
});
