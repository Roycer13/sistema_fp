<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReporteAsistenciaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $fecha;

    protected $pdfData;

    public function __construct(string $pdfData, string $fecha)
    {
        $this->pdfData = $pdfData;
        $this->fecha   = $fecha;
    }

    public function build()
    {
        return $this->subject('Reporte diario de asistencias - ' . $this->fecha)
            ->view('emails.reporte-asistencia')
            ->attachData(
                $this->pdfData,
                "reporte_asistencias_{$this->fecha}.pdf",
                ['mime' => 'application/pdf']
            );
    }
}
