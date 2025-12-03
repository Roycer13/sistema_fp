<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\GenerarReporteAsistencia;
use App\Jobs\EnviarReporteAsistenciaJob;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        GenerarReporteAsistencia::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        // Enviar reporte diario a las 08:30
        $schedule->job(new EnviarReporteAsistenciaJob)
                 ->dailyAt('08:30');
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
