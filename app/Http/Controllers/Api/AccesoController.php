<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Huellas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;

class AccesoController extends Controller
{
    /**
     * Verifica el acceso mediante una huella registrada y autorizada.
     */
    public function verificarAcceso(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'huellas_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $huella = Huellas::with('user')->where('huellas_id', $request->huellas_id)->first();

            if (!$huella) {
                return response()->json([
                    'success' => false,
                    'message' => 'Huella no registrada.'
                ], 404);
            }

            if (!$huella->authorized) {
                return response()->json([
                    'success' => false,
                    'message' => 'Huella no autorizada.'
                ], 403);
            }

            if (!$huella->user_id || !$huella->user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Huella no asignada a un usuario.'
                ], 403);
            }

            // 📌 Registrar último acceso
            $huella->ultimo_acceso = Carbon::now('America/La_Paz');

            // Opcional: concatenar días previos
            $dias = $huella->ultimos_dias ? explode(',', $huella->ultimos_dias) : [];
            $hoy = now()->format('Y-m-d');
            if (!in_array($hoy, $dias)) {
                $dias[] = $hoy;
                $huella->ultimos_dias = implode(',', array_slice($dias, -7)); // Últimos 7 días
            }

            $huella->save();

            return response()->json([
                'success' => true,
                'message' => '✅ Acceso concedido a ' . $huella->user->name,
                'user_id' => $huella->user_id,
                'ultimo_acceso' => $huella->ultimo_acceso,
                'dias_uso' => $huella->ultimos_dias,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error del servidor: ' . $e->getMessage()
            ], 500);
        }
    }
}
