<?php

use App\Http\Controllers\Api\AsistenciaApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HuellaApiController;
use Illuminate\Http\Request;

use App\Http\Controllers\Api\HuellaEstadoController;



// 1. Endpoint llamado por el ESP32 para guardar la huella al finalizar el registro.
Route::post('/huellas/registrar', [HuellaApiController::class, 'registrar']);

// 2. Endpoint llamado por el ESP32 para marcar asistencia (Ingreso/Salida).
Route::post('/asistencias/marcar', [AsistenciaApiController::class, 'marcar']);

// 3. Nuevo endpoint para que el componente Livewire verifique si el registro terminó.
Route::get('/huellas/check-enrollment', [HuellaApiController::class, 'checkEnrollment']);
Route::post('/huellas/estado', function (Request $req) {
    broadcast(new \App\Events\EstadoHuellaEvent($req->estado));
    return response()->json(['ok' => true]);
});



    return response()->json(['ok' => true]);

