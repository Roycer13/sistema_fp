<?php

namespace App\Http\Controllers;

use App\Models\Datos;
use Barryvdh\DomPDF\Facade\Pdf;

class CvController extends Controller
{
    /**
     * Genera el PDF de Hoja de Vida para UN registro de "datos" (por ID).
     * Incluye secciones y anexos de imágenes de Documentos.
     */
    public function pdfByDatos(Datos $datos)
    {
        // Cargamos relaciones necesarias (ajusta si agregas más)
        $datos->load([
            'user',
            'documentos',
            'familiares',
            'finansas',
            'profesiones',
        ]);

        // Normaliza rutas de imágenes (foto y documentos) a URLs públicas
        $fotoUrl = $this->publicUrl($datos->foto);

        $documentImages = [];
        if ($datos->documentos) {
            // lista de posibles campos con archivos en Documentos
            $docFields = [
                'carnet','croquis','titulo','contrato','libreta',
                'img_funcion','img_memo','img_inicial','img_recurrente','img_otro',
            ];

            foreach ($docFields as $f) {
                $path = $datos->documentos->{$f} ?? null;
                $url  = $this->publicUrl($path);
                if ($url && $this->isImagePath($path)) {
                    $documentImages[] = ['label' => strtoupper($f), 'url' => $url];
                }
            }
        }

        $pdf = Pdf::loadView('pdf.hoja-vida', [
            'datos'           => $datos,
            'fotoUrl'         => $fotoUrl,
            'documentImages'  => $documentImages,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream("hoja-de-vida-{$datos->id}.pdf");
    }

    private function publicUrl(?string $path): ?string
    {
        if (!$path) return null;
        // Si ya viene con "http" lo devolvemos tal cual
        if (str_starts_with($path, 'http')) return $path;
        // Caso típico: guardado en 'public' => asset('storage/...')
        return asset('storage/' . ltrim($path, '/'));
    }

    private function isImagePath(?string $path): bool
    {
        if (!$path) return false;
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg','jpeg','png','gif','webp']);
    }
}
