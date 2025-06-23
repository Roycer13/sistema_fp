<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Huellas;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'huellas_id' => 'required|integer',
        'user_id' => 'required|integer|exists:users,id',
    ]);

    // Si ya existe una huella registrada, no la duplica
    $existing = Huellas::where('huellas_id', $request->huellas_id)->first();
    if ($existing) {
        return response()->json([
            'message' => 'Huella ya registrada',
            'data' => $existing,
        ], 200);
    }

    // Puedes asignar dinámicamente el usuario si estás autenticado o usar uno por defecto
    $huellas = Huellas::create([
        'huellas_id' => $request->huellas_id,
        'user_id' => $request->user_id, // Puedes hacerlo dinámico si deseas
        'authorized' => false,
    ]);

    return response()->json([
        'message' => 'Huella registrada correctamente',
        'data' => $huellas,
    ], 201);
}

public function check(Request $request)
{
    $request->validate([
        'huellas_id' => 'required|string',
    ]);

    $huella = Huellas::where('huellas_id', $request->huellas_id)->first();

    if (!$huella) {
        return response()->json(['access' => false, 'reason' => 'no encontrado'], 404);
    }

    if ($huella->authorized) {
        return response()->json(['access' => true], 200);
    }

    return response()->json(['access' => false, 'reason' => 'no autorizado'], 403);
}
}
