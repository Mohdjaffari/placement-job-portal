<?php

use App\Http\Controllers\Api\V1\ApplicationController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CandidateProfileController;
use App\Http\Controllers\Api\V1\OpportunityController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('api.v1.auth.login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout'])
            ->name('api.v1.auth.logout');

        Route::get('/opportunities', [OpportunityController::class, 'index'])
            ->name('api.v1.opportunities.index');
        Route::get('/opportunities/{opportunity}', [OpportunityController::class, 'show'])
            ->name('api.v1.opportunities.show');
        Route::post('/opportunities', [OpportunityController::class, 'store'])
            ->name('api.v1.opportunities.store');
        Route::put('/opportunities/{opportunity}', [OpportunityController::class, 'update'])
            ->name('api.v1.opportunities.update');
        Route::delete('/opportunities/{opportunity}', [OpportunityController::class, 'destroy'])
            ->name('api.v1.opportunities.destroy');

        Route::get('/candidate/profile', [CandidateProfileController::class, 'show'])
            ->name('api.v1.candidate.profile.show');
        Route::put('/candidate/profile', [CandidateProfileController::class, 'update'])
            ->name('api.v1.candidate.profile.update');

        Route::post('/opportunities/{opportunity}/apply', [ApplicationController::class, 'apply'])
            ->name('api.v1.opportunities.apply');
        Route::get('/applications', [ApplicationController::class, 'index'])
            ->name('api.v1.applications.index');
    });
});