<?php

namespace App\Jobs;

use App\Services\ReporteAsistenciaService;
use App\Mail\ReporteAsistenciaMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Carbon\Carbon;

class EnviarReporteAsistenciaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $fecha = Carbon::now()->toDateString();

        // 1. Obtenemos el reporte con el Service
        $servicio = new ReporteAsistenciaService();
        $reporte  = $servicio->generarReporteDiario();

        // 2. Generamos el PDF en memoria (sin storage)
        $pdf = Pdf::loadView('reportes.asistencia-diaria', [
            'reporte' => $reporte,
        ]);

        $pdfData = $pdf->output();

        // 3. Obtenemos el correo destino desde config/reportes.php
        $correoDestino = Config::get('reportes.asistencia_email');

        // 4. Enviamos el mail con el PDF adjunto
        Mail::to($correoDestino)->send(
            new ReporteAsistenciaMail($pdfData, $fecha)
        );
    }
}
