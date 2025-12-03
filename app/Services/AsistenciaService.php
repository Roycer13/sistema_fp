<?php

namespace App\Services;

use App\Models\Asistencias;
use App\Models\Huellas;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class AsistenciaService
{
    /**
     * Registra una marcación de asistencia a partir de un huellas_id.
     *
     * @param  string      $huellaId      ID interno del sensor AS608
     * @param  string      $tipo          'ingreso' | 'salida'
     * @param  string|null $puntoAcceso   Identificador del punto de acceso
     * @param  Carbon|null $momento       Fecha/hora de marcación (opcional)
     * @return Asistencias
     *
     * @throws \RuntimeException si la huella no existe o no está autorizada
     */
    public function registrarMarcacion(
        string $huellaId,
        string $tipo,
        ?string $puntoAcceso = null,
        ?Carbon $momento = null
    ): Asistencias {
        $momento = $momento ?: now();

        // 1. Buscar huella activa
        $huella = Huellas::activas()
            ->porHuellaId((int)$huellaId)
            ->with('user')
            ->first();

        if (! $huella || ! $huella->user) {
            Log::warning('Intento de marcación con huella no autorizada', [
                'huella_id' => $huellaId,
                'tipo'      => $tipo,
                'punto'     => $puntoAcceso,
            ]);

            throw new \RuntimeException('Huella no autorizada o sin usuario asignado.');
        }

        // 2. Crear registro de asistencia
        $asistencia = Asistencias::create([
            'user_id'      => $huella->user_id,
            'registrado_a' => $momento,
            'tipo'         => $tipo,          // 'ingreso' o 'salida'
            'punto_acceso' => $puntoAcceso,
        ]);

        // 3. Actualizar último acceso en huellas
        $huella->ultimo_acceso = $momento;
        $huella->ultimos_dias  = $momento->toDateString();
        $huella->save();

        return $asistencia;
    }
}
