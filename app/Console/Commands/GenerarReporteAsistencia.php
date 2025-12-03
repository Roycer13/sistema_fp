<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\EnviarReporteAsistenciaJob;

class GenerarReporteAsistencia extends Command
{
    protected $signature = 'asistencia:reporte';
    protected $description = 'Genera y envía el reporte diario de asistencias por correo';

    public function handle()
    {
        // Podemos despachar el job a la cola
        dispatch(new EnviarReporteAsistenciaJob());

        $this->info('Reporte de asistencias generado y enviado (Job despachado).');
    }
}
