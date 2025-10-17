<?php

namespace App\Services;

use App\Models\Datos;
use App\Models\Registros;
class ExpedienteAggregateService
{
    public function build(Datos $datos): array
    {
        $cfg = config('expediente_report.sections', []);
        $sections = [];
        $sumFilled = 0;
        $sumTotal  = 0;

        foreach ($cfg as $key => $sec) {
            $label     = $sec['label'] ?? $key;
            $relation  = $sec['relation'] ?? null;
            $fieldsMap = $sec['fields'] ?? [];

            // Caso especial para "registros": chequear si hay al menos un registro por user_id
            if ($key === 'registros') {
                $has = Registros::where('user_id', $datos->user_id)->exists();
                $completed = $has ? ['Tiene registro biométrico inicial' => 'Sí'] : [];
                $missing   = $has ? [] : ['Tiene registro biométrico inicial'];
                $tot       = 1;
                $fill      = $has ? 1 : 0;
                $percent   = (int) round(($fill / $tot) * 100);

                $sections[$key] = compact('label','completed','missing','percent');
                $sumTotal  += $tot;
                $sumFilled += $fill;
                continue;
            }


            $record = is_null($relation) ? $datos : $datos->{$relation};

            $completed = [];
            $missing   = [];
            $tot       = max(count($fieldsMap), 1);
            $fill      = 0;

            if (!$record) {

                $missing = array_keys($fieldsMap);
            } else {
                foreach ($fieldsMap as $nice => $field) {
                    $val = data_get($record, $field);

                    if ($this->isFilled($val)) {
                        $completed[$nice] = $this->normalize($val);
                        $fill++;
                    } else {
                        $missing[] = $nice;
                    }
                }
            }

            $percent = (int) round(($fill / $tot) * 100);
            $sections[$key] = compact('label','completed','missing','percent');
            $sumTotal  += $tot;
            $sumFilled += $fill;
        }

        $overallPercent = $sumTotal ? (int) round(($sumFilled / $sumTotal) * 100) : 0;

        return [
            'sections' => $sections,
            'overall'  => ['percent' => $overallPercent, 'filled' => $sumFilled, 'total' => $sumTotal],
        ];
    }
    private function isFilled($val): bool
    {
        if (is_null($val)) return false;
        if (is_string($val) && trim($val) === '') return false;
        return true;
    }
    private function normalize($val): string
    {
        if ($val instanceof \Carbon\Carbon) {
            return $val->toDateString();
        }
        return is_scalar($val) ? (string) $val : json_encode($val, JSON_UNESCAPED_UNICODE);
    }

    public function summarizeMissingForChat(Datos $datos, int $maxSections = 6, int $maxItemsPerSection = 6): array
{
    $built = $this->build($datos);

    $overall = (int)($built['overall']['percent'] ?? 0);
    $missingBlocks = [];

    if (!isset($built['sections']) || !is_array($built['sections'])) {
        return [
            'percent' => $overall,
            'lines'   => [],
            'empty'   => true,
        ];
    }

    foreach ($built['sections'] as $secKey => $sec) {
        $label   = $sec['label']   ?? ucfirst($secKey);
        $missing = $sec['missing'] ?? [];

        if (!empty($missing) && is_array($missing)) {
            // Limita la cantidad de ítems por sección
            $items = array_slice(array_values($missing), 0, $maxItemsPerSection);
            $missingBlocks[] = $label.': '.implode(', ', $items);
        }
    }

    // Limita cantidad de secciones en la respuesta
    if (count($missingBlocks) > $maxSections) {
        $missingBlocks = array_slice($missingBlocks, 0, $maxSections);
        $missingBlocks[] = '… (hay más campos pendientes)';
    }

    return [
        'percent' => $overall,
        'lines'   => $missingBlocks,
        'empty'   => empty($missingBlocks),
    ];
}

/**
 * Versión que devuelve un string ya formateado para el chatbot.
 */
public function formatMissingForChat(Datos $datos, int $maxSections = 6, int $maxItemsPerSection = 6): string
{
    $sum = $this->summarizeMissingForChat($datos, $maxSections, $maxItemsPerSection);

    if ($sum['empty'] === true) {
        return "Está todo lleno, muchas gracias. ✅ (Completado: {$sum['percent']}%)";
    }

    $lines = implode("\n• ", $sum['lines']);
    return "Tiene esta información pendiente por llenar (avance {$sum['percent']}%):\n• {$lines}";
}


}
