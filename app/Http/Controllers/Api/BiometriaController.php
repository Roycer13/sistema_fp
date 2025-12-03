<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Huellas;
use App\Models\User;
use App\Models\Asistencias;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class BiometriaController extends Controller
{
    /**
     * 1) Pedir índice libre para enrolar (por usuario).
     * Request: { user_id:int }
     * Response: { ok:true, huellas_id:int, message:string }
     */
    public function requestIndex(Request $req)
    {
        $data = $req->validate([
            'user_id' => ['required','integer','exists:users,id'],
        ]);

        // pool simple de índices (ajusta al rango de tu AS608)
        $min = 1;
        $max = 127;

        // todos los usados
        $usados = Huellas::pluck('huellas_id')->all();
        $ocupados = array_flip($usados);

        $huellas_id = null;
        for ($i = $min; $i <= $max; $i++) {
            if (!isset($ocupados[$i])) { $huellas_id = $i; break; }
        }

        if (is_null($huellas_id)) {
            return response()->json([
                'ok' => false,
                'message' => 'No hay índices disponibles en el sensor.',
            ], 409);
        }

        return response()->json([
            'ok' => true,
            'huellas_id' => $huellas_id,
            'message' => 'Asigne este índice en el AS608 y luego confirme.',
        ]);
    }

    /**
     * 2) Confirmar enrolamiento tras grabar template en el AS608.
     * Request: { user_id:int, huellas_id:int, template_quality?:int, finger_label?:string, authorized?:bool }
     * Response: { ok:true, message, say_key }
     */
    public function confirmEnroll(Request $req)
    {
        $data = $req->validate([
            'user_id'          => ['required','integer','exists:users,id'],
            'huellas_id'       => ['required','integer','min:0','unique:huellas,huellas_id'],
            'template_quality' => ['nullable','integer','min:0','max:200'],
            'finger_label'     => ['nullable','string','max:100'],
            'authorized'       => ['nullable','boolean'],
        ]);

        $huella = Huellas::create([
            'user_id'          => $data['user_id'],
            'huellas_id'       => $data['huellas_id'],
            'template_quality' => $data['template_quality'] ?? null,
            'finger_label'     => $data['finger_label'] ?? null,
            'authorized'       => (bool)($data['authorized'] ?? true), // por defecto autoriza
        ]);

        return response()->json([
            'ok'      => true,
            'message' => 'Huella enrolada correctamente.',
            'say_key' => 'enroll_ok', // clave para audio
        ]);
    }

    /**
     * 3) Marcar asistencia por huellas_id.
     * Request: { huellas_id:int, device_id?:string }
     * Rules:
     *  - busca huella autorizada, obtiene user_id
     *  - decide 'ingreso' si no hay registro hoy o el último fue 'salida'; caso contrario 'salida'
     * Response: { ok:true, tipo:'ingreso'|'salida', message, say_key }
     */
    public function mark(Request $req)
    {
        $data = $req->validate([
            'huellas_id' => ['required','integer','min:0','exists:huellas,huellas_id'],
            'device_id'  => ['nullable','string','max:100'],
        ]);

        $huella = Huellas::where('huellas_id',$data['huellas_id'])->first();

        if (!$huella || !$huella->authorized) {
            return response()->json([
                'ok'      => false,
                'message' => 'Huella no autorizada.',
                'say_key' => 'not_authorized',
            ], 403);
        }

        $userId = $huella->user_id;

        // último registro del día
        $ultimoHoy = Asistencias::where('user_id', $userId)
            ->whereDate('created_at', now()->toDateString())
            ->orderByDesc('id')
            ->first();

        $tipo = 'ingreso';
        if ($ultimoHoy && $ultimoHoy->tipo === 'ingreso') {
            $tipo = 'salida';
        }

        $as = Asistencias::create([
            'user_id'      => $userId,
            'tipo'         => $tipo,
            'punto_acceso' => $data['device_id'] ?? null,
        ]);

        // opcional: actualizar "ultimo_acceso" en huellas
        $huella->update(['ultimo_acceso' => now()]);

        return response()->json([
            'ok'      => true,
            'tipo'    => $tipo,
            'message' => $tipo === 'ingreso' ? 'Ingreso registrado.' : 'Salida registrada.',
            'say_key' => $tipo === 'ingreso' ? 'checkin_ok' : 'checkout_ok',
        ]);
    }

    public function ping()
    {
        return response()->json(['ok' => true, 'time' => now()->toIso8601String()]);
    }
}
