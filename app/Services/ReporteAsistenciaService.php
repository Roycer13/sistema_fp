<?php

namespace App\Services;

use App\Models\Asistencias;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;

class ReporteAsistenciaService
{
    public function generarDiario()
    {
        $fecha = Carbon::now()->toDateString();

        // Resumen actualizado
        $reporte = Asistencias::resumenDiario($fecha);

        // Generamos PDF con la colección CORRECTA
        $pdf = Pdf::loadView('reportes.asistencia-diaria', [
            'reporte' => $reporte
        ])->setPaper('A4', 'portrait');

        // Nombre de archivo
        $ruta = "reportes/asistencias/diario_{$fecha}.pdf";

        // Guardar en storage/app
        Storage::put($ruta, $pdf->output());

        return $ruta;
    }

    public function generarReporteDiario()
    {
        return $this->generarDiario();
    }
}
