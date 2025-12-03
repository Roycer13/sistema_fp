<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Huellas;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
public function store(Request $request)
{
    $data = $request->validate([
        'huellas_id' => 'required|integer',
        'user_id'    => 'nullable|integer|exists:users,id',
    ]);

    // Buscamos si ya existe una huella con ese ID de sensor
    $huella = Huellas::where('huellas_id', $data['huellas_id'])->first();

    // Si ya existe
    if ($huella) {

        // Si viene un user_id y la huella aún no tiene usuario, podemos asignarlo aquí
        if (isset($data['user_id']) && $huella->user_id === null) {
            $huella->user_id = $data['user_id'];
            $huella->save();
        }

        return response()->json([
            'message' => 'Huella ya registrada',
            'data'    => $huella,
        ], 200);
    }

    // Si NO existe, la creamos
    $huella = Huellas::create([
        'huellas_id' => $data['huellas_id'],
        'user_id'    => $data['user_id'] ?? null,  // puede venir null
        'authorized' => false,                     // siempre inicia desautorizada
    ]);

    return response()->json([
        'message' => 'Huella registrada correctamente (pendiente de asignación/autorizar).',
        'data'    => $huella,
    ], 201);
}

public function check(Request $request)
{
    $data = $request->validate([
        'huellas_id' => 'required|integer',
    ]);

    $huella = Huellas::where('huellas_id', $data['huellas_id'])->first();

    if (! $huella) {
        return response()->json([
            'access' => false,
            'reason' => 'no_encontrado',
        ], 404);
    }

    // Si no tiene usuario asignado, no deberíamos permitir marcar
    if (! $huella->user_id) {
        return response()->json([
            'access' => false,
            'reason' => 'sin_usuario_asignado',
        ], 409);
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
    ], 200);
}

}
