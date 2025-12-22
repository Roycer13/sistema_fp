<?php

namespace App\Services;

use App\Models\Documentos;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\PdfToImage\Pdf;
use thiagoalessio\TesseractOCR\TesseractOCR;

class ContractOcrService
{
    public function process(Documentos $documento): void
    {
        if (! $documento->contrato) {
            return;
        }

        $pdfPath = storage_path('app/public/' . $documento->contrato);

        if (! is_file($pdfPath)) {
            return;
        }

        // Solo procesamos si es PDF
        if (strtolower(pathinfo($pdfPath, PATHINFO_EXTENSION)) !== 'pdf') {
            return;
        }

        // Nos aseguramos de que exista el directorio temporal
        $tmpDir = storage_path('app/tmp');
        if (! File::exists($tmpDir)) {
            File::makeDirectory($tmpDir, 0755, true);
        }

        // 1) Convertimos PDF -> imágenes
        $images = $this->pdfToImages($pdfPath, $tmpDir);

        if (empty($images)) {
            return;
        }

        // 2) OCR sobre cada página
        $fullText = '';

        foreach ($images as $imagePath) {
            try {
                $textoPagina = (new TesseractOCR($imagePath))
                    ->lang('spa')   // solo español por ahora
                    ->psm(6)
                    ->run();

                $fullText .= "\n" . $textoPagina;
            } catch (\Throwable $e) {
                // usamos logger() en lugar de \Log
                logger()->error('Error Tesseract en página de contrato', [
                    'message'      => $e->getMessage(),
                    'image_path'   => $imagePath,
                    'documento_id' => $documento->id,
                ]);
            }
        }

        // 3) Extraer la fecha de contratación (primera fecha numérica que aparezca)
        $fechaContrato = $this->extraerFechaContrato($fullText);

        if ($fechaContrato) {
            $documento->fecha_contrato_ocr = $fechaContrato->toDateString();
            $documento->fecha_fin_contrato = $fechaContrato->clone()->addMonths(3)->toDateString();
        }

        $documento->ocr_meta = [
            'snippet'     => Str::limit($fullText, 600),
            'text_length' => strlen($fullText),
        ];

        $documento->save();

        // 4) Limpiamos imágenes temporales
        foreach ($images as $imagePath) {
            @unlink($imagePath);
        }
    }

    protected function pdfToImages(string $pdfPath, string $tmpDir): array
    {
        try {
            $pdf = new Pdf($pdfPath);
            $pdf->setResolution(300);

            $pageCount = $pdf->getNumberOfPages();

            $images = [];
            $maxPages = min($pageCount, 2); // por rendimiento, solo primeras 2 páginas

            for ($page = 1; $page <= $maxPages; $page++) {
                $tmpImage = $tmpDir . '/ocr_' . uniqid() . "_p{$page}.jpg";
                $pdf->setPage($page)->saveImage($tmpImage);
                $images[] = $tmpImage;
            }

            return $images;
        } catch (\Throwable $e) {
            logger()->error('Error convirtiendo PDF a imágenes', [
                'message'  => $e->getMessage(),
                'pdf_path' => $pdfPath,
            ]);
            return [];
        }
    }

    protected function extraerFechaContrato(string $text): ?Carbon
    {
        // Patrón numérico: 31/12/2025, 31-12-25, 31.12.2025, etc.
        $patternNumeric = '/(\d{1,2})[\/\-\.\s](\d{1,2})[\/\-\.\s](\d{2,4})/';

        if (preg_match_all($patternNumeric, $text, $matches, PREG_SET_ORDER)) {
            // Usamos la PRIMERA fecha como fecha de contratación
            $m = $matches[0];

            $dia  = (int) $m[1];
            $mes  = (int) $m[2];
            $anio = (int) $m[3];

            if ($anio < 100) {
                $anio += 2000; // 25 -> 2025
            }

            if ($dia >= 1 && $dia <= 31 && $mes >= 1 && $mes <= 12) {
                try {
                    return Carbon::createSafe($anio, $mes, $dia);
                } catch (\Throwable $e) {
                    // si falla, devolvemos null
                }
            }
        }

        // Más adelante podemos añadir patrones tipo:
        // "La Paz, 10 de abril de 2025", cuando tengamos ejemplos reales.

        return null;
    }
}
