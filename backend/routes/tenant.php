<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    Route::get('/', function () {
        return 'This is your multi-tenant application. The id of the current tenant is ' . tenant('id');
    });

    Route::prefix('api')->group(function () {
        Route::get('/boot', function () {
             return response()->json([
                'type' => 'tenant',
                'tenant_id' => tenant('id'),
                'tenant_data' => tenant()->toArray(),
            ]);
        });

        Route::post('auth/login', [App\Http\Controllers\Tenant\AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('tests', [App\Http\Controllers\Tenant\TestController::class, 'index']);
            Route::post('admin/tests', [App\Http\Controllers\Tenant\TestController::class, 'store']);
            Route::post('admin/tests/import', [App\Http\Controllers\Tenant\TestController::class, 'import']); // Stub

            // User Management
            Route::get('admin/users', [App\Http\Controllers\Tenant\UserController::class, 'index']);
            Route::post('admin/users', [App\Http\Controllers\Tenant\UserController::class, 'store']);
        });
    });
});
