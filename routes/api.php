<?php
use App\Http\Controllers\Api\AccesoController;
use App\Http\Controllers\Api\EnrollmentController;
use Illuminate\Support\Facades\Route;


/*Route::prefix('fingerprints')->group(function () {
    Route::post('/store', [FingerprintController::class, 'store']);
    Route::post('/check', [FingerprintController::class, 'check']);
});
Route::get('/prueba', function () {
    return response()->json(['mensaje' => 'API funcionando correctamente']);
});*/
    Route::post('huellas/confirm', [EnrollmentController::class, 'confirm']);
    Route::post('huellas/store', [EnrollmentController::class, 'store']);
    Route::post('/acceso/verificar', [AccesoController::class, 'verificarAcceso']);
    //Route::post('registrar-acceso/batch', [AccesoController::class, 'storeBatch']);
