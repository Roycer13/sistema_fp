<?php

namespace App\Http\Controllers;

use App\Services\ReporteAsistenciaService;
use Illuminate\Support\Facades\Storage;

class ReporteAsistenciaController extends Controller
{
    public function descargarDiario(ReporteAsistenciaService $service)
    {
        $ruta = $service->generarDiario();
        return Storage::download($ruta);
    }

    public function vistaDiario()
    {
        $reporte = \App\Models\Asistencias::resumenDiario(now()->toDateString());
        return view('reportes.asistencia-diaria', compact('reporte'));
    }
}
