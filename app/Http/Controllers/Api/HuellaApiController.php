<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Huellas;
use Illuminate\Http\Request;

class HuellaApiController extends Controller
{
    /**
     * Endpoint llamado por el ESP32 para registrar la huella finalizada.
     * En este punto, el ESP32 ya terminó su proceso de 3 escaneos y nos da el ID.
     */
    public function registrar(Request $request)
    {
        $data = $request->validate([
            'huellas_id' => 'required|integer',
            'user_id' => 'required|integer|exists:users,id',
            'finger_label' => 'nullable|string|max:50',
            'template_quality' => 'nullable|integer|min:0|max:255',
        ]);

        // Crear o actualizar la huella
        $h = Huellas::updateOrCreate(
            ['huellas_id' => $data['huellas_id']],
            [
                'user_id' => $data['user_id'],
                'authorized' => true, // Se autoriza inmediatamente al ser registrado por la interfaz web
                'finger_label' => $data['finger_label'] ?? 'Dedo',
                'template_quality' => $data['template_quality'] ?? null,
            ]
        );

        return response()->json([
            'status' => 'ok',
            'message' => 'Huella almacenada y autorizada',
            'data' => $h,
        ]);
    }

    /**
     * Nuevo endpoint para que Livewire pueda verificar si la huella del usuario ya fue guardada.
     */
    public function checkEnrollment(Request $request)
{
    $data = $request->validate([
        'huellas_id' => 'required', // es varchar en BD, pero para el ESP32 será un número en texto
    ]);

    $huella = Huellas::where('huellas_id', $data['huellas_id'])->first();

    if (! $huella) {
        return response()->json([
            'access' => false,
            'reason' => 'no_encontrado',
        ], 404);
    }

    if (! $huella->authorized) {
        return response()->json([
            'access' => false,
            'reason' => 'no_autorizado',
        ], 403);
    }

    return response()->json([
        'access'  => true,
        'user_id' => $huella->user_id,
        'nombre'  => $huella->user?->name,
    ], 200);
}

}
