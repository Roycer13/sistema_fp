<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use App\Models\Datos;
use App\Models\Documentos;
use Illuminate\Support\Facades\Storage;


class WitService
{
    protected Client $http;
    protected string $token;
    protected string $version;

    protected int $timeout = 10;
    protected int $connectTO = 5;

    public function __construct()
    {
        $this->token   = config('services.witai.token', '');
        $this->version = config('services.witai.version', '20240304');

        if (empty($this->token)) {
            Log::warning('WitService: El token de WITAI está vacío. Defínelo en .env');
        }

        $this->http = new Client([
            'base_uri'        => 'https://api.wit.ai/',
            'timeout'         => $this->timeout,
            'connect_timeout' => $this->connectTO,
            'http_errors'     => false,
            'headers'         => [
                'Authorization' => 'Bearer ' . $this->token,
                'Accept'        => 'application/json',
            ],
        ]);
    }

    /**
     * Interpreta un texto y devuelve un array normalizado con intent, trait y entities.
     */
    public function interpret(string $q, float $minConf = 0.70): array
    {
        $raw = $this->message($q);

        if (isset($raw['error'])) {
            return $raw;
        }

        return [
            'intent'    => self::topIntent($raw['intents'] ?? [], $minConf),
            'queryType' => self::topTrait($raw['traits'] ?? [], 'query_type', $minConf),
            'entities'  => $raw['entities'] ?? [],
            'raw'       => $raw,
        ];
    }

    /**
     * Llama al endpoint /message de Wit.ai.
     */
    public function message(string $q): array
    {
        if (trim($q) === '') {
            return ['error' => 'wit_invalid_input', 'detail' => 'La pregunta está vacía'];
        }

        try {
            $res = $this->http->get('message', [
                'query' => ['q' => $q, 'v' => $this->version]
            ]);

            $status = $res->getStatusCode();
            $body = (string) $res->getBody();
            $json = json_decode($body, true);

            if ($status >= 200 && $status < 300) {
                return $json ?? [];
            }

            $detail = $json['error'] ?? $body ?: 'HTTP ' . $status;
            Log::warning('WitService.message: Wit.ai devolvió un error', compact('status', 'detail'));
            return ['error' => 'wit_http_error', 'detail' => $detail, 'status' => $status];

        } catch (GuzzleException $e) {
            Log::error('WitService.message: Excepción de conexión', ['message' => $e->getMessage()]);
            return ['error' => 'wit_connection_error', 'detail' => $e->getMessage()];
        }
    }

    public static function topIntent(array $intents, float $minConf): ?string
    {
        if (empty($intents)) return null;
        return ($intents[0]['confidence'] ?? 0) >= $minConf ? ($intents[0]['name'] ?? null) : null;
    }

    public static function topTrait(array $traits, string $name, float $minConf): ?string
{
    $candidates = [];

    // Formato “nuevo” típico: query_type:query_type
    $k1 = "{$name}:{$name}";
    if (isset($traits[$k1]) && !empty($traits[$k1])) {
        $candidates[] = $traits[$k1][0];
    }

    // Por si viniera directo como “query_type”
    if (isset($traits[$name]) && !empty($traits[$name])) {
        $candidates[] = $traits[$name][0];
    }

    // Evalúa el mejor candidato
    foreach ($candidates as $top) {
        if (($top['confidence'] ?? 0) >= $minConf) {
            return $top['value'] ?? null;
        }
    }
    return null;
}


    public static function firstEntityValue(array $entities, string $entityName): ?string
    {
        // Usamos una expresión regular para manejar tanto 'wit$number:number' como 'mes:mes'
        $key = preg_grep("/^{$entityName}/i", array_keys($entities));
        if (empty($key)) return null;

        $entity = $entities[current($key)][0] ?? null;
        return $entity ? (string) ($entity['value'] ?? null) : null;
    }

    public function expedienteSummaryForUser(int $userId): ?array
    {
        $datos = Datos::with(['documentos','familiares','finansas','profesiones','asistencias','eventos'])
            ->where('user_id', $userId)
            ->first();

        if (!$datos) return null;

        return $this->buildExpedienteAggregate($datos);
    }

    /**
     * Calcula faltantes/porcentaje por sección y global (ponderado por #campos).
     */
    public function buildExpedienteAggregate(Datos $datos): array
    {
        // Si tienes config('expediente_report.sections') úsalo; si no, defaults:
        $sections = config('expediente_report.sections') ?? [
            // Sección 1: Datos Personales
            [
                'key'    => 'datos',
                'label'  => 'Datos personales',
                'source' => 'datos', // modelo principal
                'fields' => [
                    ['key'=>'nombres',       'label'=>'Nombres'],
                    ['key'=>'apellido_pat',  'label'=>'Apellido paterno'],
                    ['key'=>'apellido_mat',  'label'=>'Apellido materno'],
                    ['key'=>'carnet',        'label'=>'Cédula de identidad'],
                    ['key'=>'email',         'label'=>'Correo'],
                    ['key'=>'celular',       'label'=>'Celular'],
                    ['key'=>'domicilio',     'label'=>'Domicilio'],
                ],
            ],
            // Sección 2: Documentos
            [
                'key'    => 'documentos',
                'label'  => 'Documentos',
                'source' => 'documentos', // relación $datos->documentos
                'fields' => [
                    ['key'=>'carnet',         'label'=>'PDF Carnet'],
                    ['key'=>'croquis',        'label'=>'Croquis'],
                    ['key'=>'titulo',         'label'=>'Título profesional (PDF/DOC)'],
                    ['key'=>'contrato',       'label'=>'Contrato'],
                    ['key'=>'libreta',        'label'=>'Libreta militar/servicio'],
                    ['key'=>'img_memo',       'label'=>'Memorándum'],
                    ['key'=>'img_inicial',    'label'=>'Memorándum inicial'],
                ],
            ],
            // Sección 3: Finanzas
            [
                'key'    => 'finanzas',
                'label'  => 'Información financiera',
                'source' => 'finansas',
                'fields' => [
                    ['key'=>'institucion', 'label'=>'Entidad financiera'],
                    ['key'=>'cuenta',      'label'=>'Número de cuenta'],
                ],
            ],
            // Sección 4: Profesiones / Formación
            [
                'key'    => 'profesiones',
                'label'  => 'Formación / profesión',
                'source' => 'profesiones',
                'fields' => [
                    ['key'=>'profesion',    'label'=>'Profesión'],
                    ['key'=>'cargo',        'label'=>'Cargo'],
                    ['key'=>'grado_aca',    'label'=>'Grado académico'],
                    ['key'=>'instituto',    'label'=>'Instituto'],
                    ['key'=>'ciudad_pais',  'label'=>'Ciudad/País'],
                    ['key'=>'folio_g',      'label'=>'Folio'],
                ],
            ],
        ];

        $resultSections = [];
        $totalFields    = 0;
        $totalFilled    = 0;

        foreach ($sections as $sec) {
            [$filled, $count, $missingLabels] = $this->computeSection($datos, $sec);
            $secPercent = $count > 0 ? (int) round(($filled / $count) * 100) : 0;

            $resultSections[] = [
                'key'     => $sec['key'],
                'label'   => $sec['label'],
                'percent' => $secPercent,
                'missing' => $missingLabels,
            ];

            $totalFields += $count;
            $totalFilled += $filled;
        }

        $overall = [
            'percent' => $totalFields > 0 ? (int) round(($totalFilled / $totalFields) * 100) : 0,
            'filled'  => $totalFilled,
            'total'   => $totalFields,
        ];

        return [
            'overall'  => $overall,
            'sections' => $resultSections,
        ];
    }
protected function computeSection(Datos $datos, array $sec): array
    {
        $count = 0;
        $filled = 0;
        $missing = [];

        $source = $sec['source'] ?? 'datos'; // 'datos' | 'documentos' | 'profesiones' | 'finansas' ...
        $rel    = $source === 'datos' ? $datos : ($datos->{$source} ?? null);

        foreach (($sec['fields'] ?? []) as $f) {
            $count++;
            $key   = $f['key'];
            $label = $f['label'] ?? $key;

            $val = null;
            if ($source === 'datos') {
                $val = $datos->{$key} ?? null;
            } else {
                $val = $rel?->{$key} ?? null;
            }

            if ($this->isFilled($val)) {
                $filled++;
            } else {
                $missing[] = $label;
            }
        }

        return [$filled, $count, $missing];
    }

    protected function isFilled($v): bool
    {
        // consideran string "0" como lleno; ajusta a tu criterio:
        return !is_null($v) && $v !== '' && !(is_array($v) && empty($v));
    }
    public function documentStatusForUser(int $userId): array
    {
        $datos = Datos::with('documentos')->where('user_id', $userId)->first();
        if (!$datos || !$datos->documentos) {
            return [
                'exists'  => false,
                'message' => 'No encuentro documentos asociados a tu expediente.',
                'flags'   => [],
                'urls'    => [],
            ];
        }

        $doc = $datos->documentos;

        // Helper URL pública en el disco 'public'
        $pubUrl = fn (?string $path) => $path ? Storage::disk('public')->url($path) : null;

        $flags = [
            'carnet'          => (bool) $doc->carnet,
            'titulo'          => (bool) $doc->titulo,
            'contrato'        => (bool) $doc->contrato,
            'libreta'         => (bool) $doc->libreta,
            'croquis'         => (bool) $doc->croquis,
            'img_inicial'     => (bool) $doc->img_inicial,
            'img_recurrente'  => (bool) $doc->img_recurrente,
            'img_memo'        => (bool) $doc->img_memo,
            'img_funcion'     => (bool) $doc->img_funcion,
            'img_otro'        => (bool) $doc->img_otro,
        ];

        $urls = [
            'carnet'          => $pubUrl($doc->carnet),
            'titulo'          => $pubUrl($doc->titulo),
            'contrato'        => $pubUrl($doc->contrato),
            'libreta'         => $pubUrl($doc->libreta),
            'croquis'         => $pubUrl($doc->croquis),
            'img_inicial'     => $pubUrl($doc->img_inicial),
            'img_recurrente'  => $pubUrl($doc->img_recurrente),
            'img_memo'        => $pubUrl($doc->img_memo),
            'img_funcion'     => $pubUrl($doc->img_funcion),
            'img_otro'        => $pubUrl($doc->img_otro),
        ];

        return [
            'exists'  => true,
            'flags'   => $flags,
            'urls'    => $urls,
            'message' => null,
        ];
    }
    public static function yesNo(bool $b): string
    {
        return $b ? 'sí' : 'no';
    }

}
