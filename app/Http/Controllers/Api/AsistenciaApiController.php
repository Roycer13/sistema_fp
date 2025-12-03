<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asistencias; // Asegúrate de que este modelo exista
use App\Models\Huellas;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AsistenciaApiController extends Controller
{
    /**
     * Marca la asistencia basándose en el ID de la huella enviado por el sensor.
     */
   public function marcar(Request $request)
    {
        // 👇 IMPORTANTE: aquí usamos user_id, no huellas_id
        $data = $request->validate([
            'user_id'   => 'required|exists:users,id',
            'device_id' => 'nullable|string|max:50',
        ]);

        $now   = Carbon::now();
        $hoy   = $now->toDateString();
        $user  = $data['user_id'];
        $punto = $data['device_id'] ?? 'DESCONOCIDO';

        // Buscar registro del día actual
        $registro = Asistencias::where('user_id', $user)
            ->whereDate('registrado_a', $hoy)
            ->first();

        // 🟢 Caso A: NO hay registro hoy → INGRESO
        if (! $registro) {
            $registro = Asistencias::create([
                'user_id'      => $user,
                'registrado_a' => $now,
                'salida_a'     => null,
                'tipo'         => 'ingreso',
                'punto_acceso' => $punto,
            ]);

            return response()->json([
                'status'  => 'ok',
                'accion'  => 'ingreso',
                'hora'    => $now->toTimeString(),
                'fecha'   => $hoy,
                'mensaje' => 'Ingreso registrado correctamente.',
            ], 201);
        }

        // 🟡 Caso B: tiene ingreso pero SIN salida → SALIDA
        if (is_null($registro->salida_a)) {
            $registro->update([
                'salida_a'     => $now,
                'tipo'         => 'salida',
                'punto_acceso' => $punto,
            ]);

            return response()->json([
                'status'  => 'ok',
                'accion'  => 'salida',
                'hora'    => $now->toTimeString(),
                'fecha'   => $hoy,
                'mensaje' => 'Salida registrada correctamente.',
            ], 200);
        }

        // 🔴 Caso C: ya tiene ingreso y salida → COMPLETO (no modifica BD)
        return response()->json([
            'status'  => 'ok',
            'accion'  => 'completo',
            'hora'    => $now->toTimeString(),
            'fecha'   => $hoy,
            'mensaje' => 'El usuario ya tiene ingreso y salida registrados hoy.',
        ], 200);
    }


}
