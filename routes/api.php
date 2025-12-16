<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// Sanctum CSRF cookie route
Route::get('/sanctum/csrf-cookie', function () {
    return response()->json(['csrf' => csrf_token()]);
})->middleware('web');

Route::prefix('v1')->group(function () {
    require __DIR__ . '/auth.php';



    // Public company routes
    Route::get('companies', [App\Http\Controllers\CompanyController::class, 'index']);
    Route::get('companies/{company}', [App\Http\Controllers\CompanyController::class, 'show']);

    // Public vacancy routes
    Route::get('vacancies', [App\Http\Controllers\VacancyController::class, 'index']);
    Route::get('vacancies/{vacancy}', [App\Http\Controllers\VacancyController::class, 'show']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('companies', [App\Http\Controllers\CompanyController::class, 'store']);
        Route::put('companies/{company}', [App\Http\Controllers\CompanyController::class, 'update']);
        Route::delete('companies/{company}', [App\Http\Controllers\CompanyController::class, 'destroy']);
        Route::get('my-company', [App\Http\Controllers\CompanyController::class, 'myCompany']);

        Route::post('vacancies', [App\Http\Controllers\VacancyController::class, 'store']);
        Route::put('vacancies/{vacancy}', [App\Http\Controllers\VacancyController::class, 'update']);
        Route::delete('vacancies/{vacancy}', [App\Http\Controllers\VacancyController::class, 'destroy']);
    });
});
