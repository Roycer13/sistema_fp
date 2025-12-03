<?php

namespace App\Livewire\Datos;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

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

    // FKs opcionales
    public ?int $id_documentos = null, $id_finansas = null, $id_familiares = null,
        $id_profesiones = null, $id_asistencias = null, $id_eventos = null;

    // Modal
    public bool $modalOpen = false;
    public int $percent = 0;
    public array $missingBySection = [];
    public string $modalMessage = '';

    /* ================= VALIDACIÓN ================= */

    // Reglas
    protected array $rules = [
        'fotoFile'        => 'required|image|max:2048',

        'grado'           => 'required|string|min:2',
        'nombres'         => 'required|string|min:2',
        'apellido_pat'    => 'required|string|min:2',
        'apellido_mat'    => 'nullable|string',
        'fecha_nac'       => 'required|date',
        'provincia'       => 'required|string',
        'canton'          => 'required|string',
        'departamento'    => 'required|string',

        'fecha_egres'     => 'nullable|date',
        'inst_egres'      => 'nullable|string',
        'carnet_mil'      => 'nullable|string',

        'carnet'          => 'required|string|min:4',
        'seguro'          => 'required|string',
        'tipo_sangre'     => 'required|string',
        'alergias'        => 'required|string', // “ninguno” si no aplica
        'estado_civil'    => 'required|string',
        'apellido_casada' => 'nullable|string',

        'domicilio'       => 'required|string',
        'celular'         => 'required|string|min:6',
        'email'           => 'required|email',
        'contacto_emer'   => 'required|string|min:2',
        'celular_emer'    => 'required|string|min:6',
    ];

    // Mensajes
    protected array $messages = [
        '*.required'        => 'Espacio Obligatorio',
        'email.email'       => 'Formato de correo no válido',
        'fotoFile.image'    => 'Debe ser una imagen',
        'fotoFile.max'      => 'La imagen no debe superar 2MB',
        'celular.min'       => 'Debe tener al menos 6 dígitos',
        'celular_emer.min'  => 'Debe tener al menos 6 dígitos',
        'nombres.min'       => 'Debe tener al menos 2 caracteres',
        'apellido_pat.min'  => 'Debe tener al menos 2 caracteres',
        'grado.min'         => 'Debe tener al menos 2 caracteres',
        'carnet.min'        => 'Debe tener al menos 4 caracteres',
    ];

    // Etiquetas amigables (opcional)
    protected array $validationAttributes = [
        'grado'         => 'Cargo Institucional',
        'nombres'       => 'Nombres',
        'apellido_pat'  => 'Apellido Paterno',
        'apellido_mat'  => 'Apellido Materno',
        'fecha_nac'     => 'Fecha de Nacimiento',
        'carnet'        => 'Carnet de Identidad',
        'seguro'        => 'N° de Seguro',
        'tipo_sangre'   => 'Tipo de Sangre',
        'alergias'      => 'Alergias',
        'domicilio'     => 'Domicilio',
        'celular'       => 'Celular',
        'email'         => 'Email',
        'contacto_emer' => 'Nombre de Contacto de Emergencia',
        'celular_emer'  => 'Celular de Contacto de Emergencia',
    ];

    // Validación en vivo por campo
    public function updated($propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function render()
    {
        // Traer el último "Datos" del usuario autenticado (si existe)
        $datos = Datos::where('user_id', Auth::id())->latest('id')->first();

        return view('livewire.datos.datos-create', compact('datos'));
    }

    public function guardar()
    {
        try {
            $this->validate();
        } catch (ValidationException $e) {
            // Notificación opcional (toast) + foco al primer campo con error
            $firstField = array_key_first($e->validator->errors()->messages());
            $firstError = $e->validator->errors()->first();
            // Envía eventos de navegador (escúchalos en la vista con Alpine/JS si quieres)
            $this->dispatch('toast', type: 'error', message: $firstError);
            $this->dispatch('focus-field', name: $firstField);
            throw $e; // permite que Livewire pinte los @error en Blade
        }

        $user = Auth::user();

        // IDs relacionados (si tu modelo User tiene esas relaciones)
        $this->id_documentos  = optional($user->documentos)->id;
        $this->id_finansas    = optional($user->finansas)->id;
        $this->id_familiares  = optional($user->familiares)->id;
        $this->id_profesiones = optional($user->profesiones)->id;
        $this->id_asistencias = optional($user->asistencias)->id;
        $this->id_eventos     = optional($user->eventos)->id;

        // Guardar foto (si viene)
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

            // Reporte de expediente
            $built = app(ExpedienteAggregateService::class)->build($datos);

            $this->percent = $built['overall']['percent'] ?? 0;
            $this->missingBySection = [];
            foreach ($built['sections'] ?? [] as $sec) {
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

            // Toast opcional de éxito
            $this->dispatch('toast', type: 'success', message: 'Datos guardados correctamente.');

        } catch (\Throwable $e) {
            // Toast/alerta de error
            $this->dispatch('toast', type: 'error', message: 'Error al guardar: '.$e->getMessage());
            session()->flash('error', 'Error al guardar: '.$e->getMessage());
            return;
        }
    }

    public function rememberAndGoIndex()
    {
        session()->flash('ok', '¡Entendido! Puedes completar luego.');
        return redirect()->route('datos.index');
    }
}
