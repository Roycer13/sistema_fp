<?php

namespace App\Livewire\Datos;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Facades\Auth;

use App\Models\Datos;
use App\Services\ExpedienteAggregateService;

class DatosCreate extends Component
{
    use WithFileUploads;
    public ?TemporaryUploadedFile $fotoFile = null;

    // Campos principales
    public ?string $grado = null, $especialidad = null, $nombres = null, $apellido_pat = null,
        $apellido_mat = null, $fecha_nac = null, $provincia = null, $canton = null, $departamento = null,
        $fecha_egres = null, $inst_egres = null, $carnet = null, $carnet_mil = null, $seguro = null,
        $tipo_sangre = null, $alergias = null, $estado_civil = null, $apellido_casada = null,
        $domicilio = null, $celular = null, $email = null, $contacto_emer = null, $celular_emer = null;

    // FKs opcionales (si ya existen registros relacionados)
    public ?int $id_documentos = null, $id_finansas = null, $id_familiares = null,
        $id_profesiones = null, $id_asistencias = null, $id_eventos = null;

    // -------- Modal de resultado --------
    public bool $modalOpen = false;
    public int $percent = 0;
    /** @var array<int, array{label:string, items:array<int,string>, percent?:int}> */
    public array $missingBySection = [];
    public string $modalMessage = '';

    public function render()
    {
        $datos = Datos::find(Auth::id());
        return view('livewire.datos.datos-create',compact('datos'));

    }

    public function guardar()
{
    // Validación básica
    $this->validate([
        'nombres' => 'required|string|max:255',
        'apellido_pat' => 'required|string|max:255',
        'fotoFile' => 'nullable|image|max:2048',
    ]);

    $user = Auth::user();

    // Obtener IDs opcionales
    $this->id_documentos  = optional($user->documentos)->id;
    $this->id_finansas    = optional($user->finansas)->id;
    $this->id_familiares  = optional($user->familiares)->id;
    $this->id_profesiones = optional($user->profesiones)->id;
    $this->id_asistencias = optional($user->asistencias)->id;
    $this->id_eventos     = optional($user->eventos)->id;

    // Guardar foto
    $fotoPath = null;
    if ($this->fotoFile instanceof TemporaryUploadedFile) {
        $nombre = time().'_foto.'.$this->fotoFile->getClientOriginalExtension();
        $fotoPath = $this->fotoFile->storeAs('datos_uploads/fotos', $nombre, 'public');

    }

    $payload = [
        "user_id"         => $user->id,
        "foto"            => $fotoPath,
        "grado"           => $this->grado,
        "especialidad"    => $this->especialidad,
        "nombres"         => $this->nombres,
        "apellido_pat"    => $this->apellido_pat,
        "apellido_mat"    => $this->apellido_mat,
        "fecha_nac"       => $this->fecha_nac,
        "provincia"       => $this->provincia,
        "canton"          => $this->canton,
        "departamento"    => $this->departamento,
        "fecha_egres"     => $this->fecha_egres,
        "inst_egres"      => $this->inst_egres,
        "carnet"          => $this->carnet,
        "carnet_mil"      => $this->carnet_mil,
        "seguro"          => $this->seguro,
        "tipo_sangre"     => $this->tipo_sangre,
        "alergias"        => $this->alergias,
        "estado_civil"    => $this->estado_civil,
        "apellido_casada" => $this->apellido_casada,
        "domicilio"       => $this->domicilio,
        "celular"         => $this->celular,
        "email"           => $this->email,
        "contacto_emer"   => $this->contacto_emer,
        "celular_emer"    => $this->celular_emer,
        "id_documentos"   => $this->id_documentos,
        "id_finansas"     => $this->id_finansas,
        "id_familiares"   => $this->id_familiares,
        "id_profesiones"  => $this->id_profesiones,
        "id_asistencias"  => $this->id_asistencias,
        "id_eventos"      => $this->id_eventos,
    ];

    try {
        $datos = Datos::create($payload);

        // Construir el reporte
        $built = app(ExpedienteAggregateService::class)->build($datos);

        $this->percent = $built['overall']['percent'];
        $this->missingBySection = [];

        foreach ($built['sections'] as $sec) {
            if (!empty($sec['missing'])) {
                $this->missingBySection[] = [
                    'label'   => $sec['label'],
                    'items'   => array_values($sec['missing']),
                    'percent' => $sec['percent'] ?? null,
                ];
            }
        }

        $this->modalMessage = $this->percent >= 100
            ? 'Está todo lleno, muchas gracias.'
            : 'Tiene esta información pendiente por llenar:';

        $this->modalOpen = true;

    } catch (\Throwable $e) {
        // MOSTRAR EL ERROR REAL
        session()->flash('error', 'Error al guardar: '.$e->getMessage());

        // También loguear el error completo
    return;
    }
}

    public function rememberAndGoIndex()
    {
        session()->flash('ok', '¡Entendido! Puedes completar luego.');
        return redirect()->route('datos.index');
    }
}
