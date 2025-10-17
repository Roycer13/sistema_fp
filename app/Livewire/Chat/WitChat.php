<?php

namespace App\Livewire\Chat;

use Livewire\Component;
use App\Services\WitService;
use Illuminate\Support\Facades\Auth;
use App\Models\Datos;
use App\Models\Documentos;
use App\Services\ExpedienteAggregateService;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;


class WitChat extends Component
{
    public string $question = '';
    public string $answer   = '';
    public array $history = [];

    private float $MIN_CONF = 0.60;

    public function render()
    {
        return view('livewire.chat.wit-chat');
    }

    public function ask(WitService $wit)
    {


        $this->validate(['question' => 'required|string|min:2']);
        $this->pushHistory('user', $this->question);

        $res = $wit->interpret($this->question, $this->MIN_CONF);

        if (isset($res['error'])) {
            $msg = "Error al conectar con Wit.ai: {$res['detail']}";
            $this->answer = $msg;
            $this->pushHistory('assistant', $msg);
            return;
        }

        $intent    = $res['intent'];
        $queryType = $res['queryType'];
        $entities  = $res['entities'] ?? [];

        if (!$intent || !$queryType) {
            $msg = 'No entendí tu consulta con suficiente claridad. ¿Puedes reformularla?';
            $this->answer = $msg;
            $this->pushHistory('assistant', $msg);
            return;
        }

        $user    = Auth::user();
        $isAdmin = $user && $user->hasRole('admin');
        $reply = null;

        switch ($queryType) {
            case 'personal':
                $reply = $this->routePersonal($intent, $entities);
                break;

            case 'admin':
                if (!$isAdmin) {
                    $reply = 'No tienes permisos para consultas administrativas.';
                    break;
                }
                $reply = $this->routeAdmin($intent, $entities);
                break;

            case 'contrataciones':
                if (!$isAdmin) { // O un rol específico 'contrataciones'
                    $reply = 'Solo personal autorizado puede consultar contrataciones.';
                    break;
                }
                $reply = $this->routeContrataciones($intent, $entities);
                break;

            case 'auditoria':
                if (!$isAdmin) { // O un rol específico 'auditor'
                    $reply = 'Solo personal autorizado puede consultar esta sección.';
                    break;
                }
                $reply = $this->routeAuditoria($intent, $entities);
                break;

            default:
                $reply = 'Categoría no reconocida. Intenta de nuevo.';
        }

        $this->answer = $reply ?: 'No tengo una respuesta para esa consulta todavía.';
        $this->pushHistory('assistant', $this->answer);
        $this->question = ' '; // Limpiar el input después de responder

        // Si faltan intent o trait, intenta heurísticas
if (!$intent || !$queryType) {
    $q = mb_strtolower($this->question);
    // Fallback 1: “qué me falta” => categoría personal + intent directo
    if (str_contains($q, 'qué me falta') || str_contains($q, 'que me falta')) {
        $intent    = $intent ?? 'que_me_falta';
        $queryType = $queryType ?? 'personal';
    }
}

// Heurística rápida por texto si faltan intent/trait
if (!$intent || !$queryType) {
    $q = mb_strtolower($this->question);

    // Preguntas típicas sobre documentos
    $docHints = ['título', 'titulo', 'documento', 'documentos', 'cargado', 'subí', 'subido', 'subida', 'subir'];
    foreach ($docHints as $h) {
        if (str_contains($q, $h)) {
            $intent    = $intent    ?: 'documentos_cargados';
            $queryType = $queryType ?: 'personal';
            break;
        }
    }
}

    }
    protected function routePersonal(string $intent, array $entities): string
{
    switch ($intent) {
        case 'consultar_mis_datos':
            return $this->consultarMisDatos();

        case 'que_me_falta':   // <-- vuelve a existir
            return $this->queMeFalta();

       case 'documentos_cargados':
                return $this->documentosCargados($entities);

        default:
            return 'No reconozco esa consulta personal.';
    }
}

protected function queMeFalta(): string
{
    $userId = auth()->id();
    if (!$userId) {
        return 'Debes iniciar sesión para consultar tu expediente.';
    }

    $datos = Datos::where('user_id', $userId)->first();
    if (!$datos) {
        return 'No encuentro tu registro de datos personales.';
    }

    /** @var ExpedienteAggregateService $agg */
    $agg = app(ExpedienteAggregateService::class);

    // Puedes ajustar máximos según prefieras
    // (p.ej. mostrar hasta 5 secciones y 5 ítems por sección)
    return $agg->formatMissingForChat($datos, maxSections: 5, maxItemsPerSection: 5);
}
    protected function routeAdmin(string $intent, array $entities): string
    {
        switch ($intent) {
            case 'consultar_usuario_por_ci':
                return $this->consultarUsuarioPorCI($entities);
            // ... otros intents de admin ...
            default:
                return 'No reconozco esa consulta administrativa.';
        }
    }

    protected function routeContrataciones(string $intent, array $entities): string
    {
        switch ($intent) {
            case 'consultar_vencimiento_contratos': // <-- INTENT NUEVO
                return $this->consultarVencimientoContratos($entities);
            default:
                return 'Consulta de contrataciones no reconocida.';
        }
    }

    protected function routeAuditoria(string $intent, array $entities): string
    {
         switch ($intent) {
            case 'quien_modifico_expediente': // <-- INTENT NUEVO
                return $this->quienModificoExpediente($entities);
            default:
                return 'Consulta de auditoría no reconocida.';
        }
    }

        protected function consultarMisDatos(): string
    {
        $datos = Datos::where('user_id', auth()->id())->first();
        if (!$datos) return 'No encuentro tu registro de datos personales.';

        $nombreCompleto = trim("{$datos->nombres} {$datos->apellido_pat} {$datos->apellido_mat}");
        return "Tus datos: Nombre: **{$nombreCompleto}**, CI: **{$datos->carnet}**, Email: **{$datos->email}**, Celular: **{$datos->celular}**.";
    }

    protected function consultarUsuarioPorCI(array $entities): string
    {
        $ci = WitService::firstEntityValue($entities, 'wit$number:number');
        if (!$ci) return 'Para buscar, necesito el número de CI. Ejemplo: "Busca al usuario con CI 1234567".';

        $datos = Datos::where('carnet', $ci)->first();
        if (!$datos) return "No encuentro un usuario con el CI {$ci}.";

        $nombreCompleto = trim("{$datos->nombres} {$datos->apellido_pat} {$datos->apellido_mat}");
        return "Usuario encontrado: **{$nombreCompleto}** (CI: {$datos->carnet}), Email: {$datos->email}, Celular: {$datos->celular}.";
    }

    protected function consultarVencimientoContratos(array $entities): string
    {
        $mes = WitService::firstEntityValue($entities, 'mes:mes');
        if (!$mes) return 'Necesito saber el mes para buscar. Ejemplo: "Contratos que vencen en diciembre".';


        $meses = ['enero' => 1, 'febrero' => 2, 'marzo' => 3, 'abril' => 4, 'mayo' => 5, 'junio' => 6, 'julio' => 7, 'agosto' => 8, 'septiembre' => 9, 'octubre' => 10, 'noviembre' => 11, 'diciembre' => 12];
        $numeroMes = $meses[strtolower($mes)] ?? null;
        if (!$numeroMes) return "No reconozco '{$mes}' como un mes válido.";


        $vencimientos = Documentos::with('user.datos')
            ->whereMonth('contrato_vencimiento', $numeroMes)
            ->whereYear('contrato_vencimiento', '>=', now()->year)
            ->get();

        if ($vencimientos->isEmpty()) {
            return "No hay contratos registrados que venzan en el mes de **{$mes}**.";
        }

        $lista = $vencimientos->map(function ($doc) {
            $nombre = $doc->user->datos->nombres ?? $doc->user->name;
            $apellido = $doc->user->datos->apellido_pat ?? '';
            $fecha = Carbon::parse($doc->contrato_vencimiento)->format('d/m/Y');
            return "• **{$nombre} {$apellido}** (Vence: {$fecha})";
        })->implode("\n");

        return "Los siguientes contratos vencen en **{$mes}**:\n{$lista}";
    }


    protected function quienModificoExpediente(array $entities): string
    {
        $ci = WitService::firstEntityValue($entities, 'wit$number:number');
        if (!$ci) return 'Para buscar, necesito el número de CI del expediente.';


        $datos = Datos::where('carnet', $ci)->first();
        if (!$datos) return "No encuentro un expediente para el CI {$ci}.";

        $fechaModificacion = $datos->updated_at->setTimezone('America/La_Paz')->format('d/m/Y \a \l\a\s H:i');

        $modificadoPor = "un administrador";

        return "El expediente de **{$datos->nombres} {$datos->apellido_pat}** (CI: {$ci}) fue modificado por última vez por **{$modificadoPor}** el **{$fechaModificacion}**.";
    }

    protected function pushHistory(string $role, string $text): void
    {
        $this->history[] = ['role' => $role, 'text' => $text, 'ts' => now()->toDateTimeString()];
    }

     protected function documentosCargados(): string
    {
        $userId = auth()->id();
        $doc = Documentos::where('user_id', $userId)->first();

        if (!$doc) {
            $msg = 'No encuentro documentos asociados a tu expediente.';
            $this->answer = $msg;
            $this->pushHistory('assistant', $msg);
            return $msg;
        }

        // columna => etiqueta bonita
        $campos = [
            'carnet'         => 'Carnet',
            'titulo'         => 'Título',
            'contrato'       => 'Contrato',
            'libreta'        => 'Libreta',
            'croquis'        => 'Croquis',
            'img_funcion'    => 'Memorándum de Función',
            'img_memo'       => 'Memorándum',
            'img_inicial'    => 'Memorándum Inicial',
            'img_recurrente' => 'Memorándum Recurrente',
            'img_otro'       => 'Otro Documento',
        ];

        $lineasTxt = [];

        foreach ($campos as $col => $label) {
            $path = $doc->{$col} ?? null;
            $tiene = !empty($path);
            // texto plano
            $lineasTxt[] = "* {$label}: " . ($tiene ? 'si ✅' : 'no ❌')."\n";
        }
        $plain = implode('   ', $lineasTxt);

        $this->answer = $plain;

        return $plain;
    }


}
