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

use App\Http\Controllers\Central\AuthController;
use App\Http\Controllers\Central\TenantController;

Route::get('/boot', function () {
    return response()->json([
        'type' => 'central',
        'app_name' => 'SaaS Super Admin',
    ]);
});

Route::prefix('super')->group(function () {
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'can:view-central-dashboard'])->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('tenants', [TenantController::class, 'store']);
        Route::get('tenants', [TenantController::class, 'index']);
    });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
