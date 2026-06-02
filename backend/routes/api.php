<?php

use App\Http\Controllers\Api\V1\FaceSwapJobController;
use App\Http\Controllers\Api\V1\InternalVideoJobController;
use App\Http\Controllers\Api\V1\VideoJobController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/face-swap', [FaceSwapJobController::class, 'store'])->name('face-swap.store');

    Route::get('/video-jobs', [VideoJobController::class, 'index'])->name('video-jobs.index');
    Route::get('/video-jobs/{videoJob}', [VideoJobController::class, 'show'])->name('video-jobs.show');
    Route::get('/video-jobs/{videoJob}/result', [VideoJobController::class, 'result'])->name('video-jobs.result');
});

Route::prefix('v1/internal')->group(function () {
    Route::patch('/video-jobs/{videoJob}/progress', [InternalVideoJobController::class, 'progress']);
    Route::patch('/video-jobs/{videoJob}/completed', [InternalVideoJobController::class, 'completed']);
    Route::patch('/video-jobs/{videoJob}/failed', [InternalVideoJobController::class, 'failed']);
});

