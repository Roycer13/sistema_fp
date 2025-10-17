<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

use App\Models\Datos;

class ExpedienteAdminPdfMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
         public Datos $datos,
        public int $percent,
        public string $pdfBinary
    )
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Expediente Admin Pdf Mail',
        );
    }

     public function build()
    {
        return $this->subject("Expediente de {$this->datos->user->name} ({$this->percent}%)")
            ->markdown('emails.expediente-admin', [
                'datos' => $this->datos,
                'percent' => $this->percent,
            ])
            ->attachData($this->pdfBinary, "expediente-{$this->datos->id}.pdf", [
                'mime' => 'application/pdf',
            ]);
    }
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.expediente-admin',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
