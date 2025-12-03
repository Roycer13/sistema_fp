<?php

namespace App\Livewire\Caero;

use App\Models\CursoAero;
use App\Models\Profesiones;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CaeroCreate extends Component
{
    use WithFileUploads;

    public ?string $ano_mes = null;
    public ?string $nombre_evento = null;
    public ?string $duracion = null;
    public ?string $n_folio = null;

    /** @var TemporaryUploadedFile|null */
    public $documento; // PDF opcional

    protected $rules = [
        'ano_mes'       => 'nullable|regex:/^\d{4}\-(0[1-9]|1[0-2])$/', // YYYY-MM
        'nombre_evento' => 'required|string|max:255',
        'duracion'      => 'nullable|string|max:255',
        'n_folio'       => 'nullable|string|max:255',
        'documento'     => 'nullable|file|mimes:pdf|max:20480', // 20MB
    ];

    public function render()
    {
        return view('livewire.caero.caero-create');
    }

    public function guardar()
    {
        $data = $this->validate();

        // Asegurar que el usuario tenga su fila en profesiones y obtener su ID
        $prof = Profesiones::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                // valores por defecto mínimos si tu tabla exige columnas no null
                'profesion'    => null,
                'cargo'        => null,
                'grado_aca'    => null,
                'descripcion'  => null,
                'gestion'      => null,
                'instituto'    => null,
                'ciudad_pais'  => null,
                'folio_g'      => null,
            ]
        );

        // Subir PDF si viene
        $ruta = null;
        if ($this->documento instanceof TemporaryUploadedFile) {
            $nombre = time().'_curso_aereo.pdf';
            $ruta   = $this->documento->storeAs('cursos/aereo', $nombre, 'public'); // storage/app/public/...
        }

        try {
            CursoAero::create([
                'profesiones_id' => $prof->id,         // <— FK buena
                'ano_mes'        => $this->ano_mes,
                'nombre_evento'  => $this->nombre_evento,
                'duracion'       => $this->duracion,
                'n_folio'        => $this->n_folio,
                'documento'      => $ruta,             // ruta en storage
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->addError('nombre_evento', 'Error al guardar: '.$e->getMessage());
            return;
        }

        session()->flash('success', 'Curso Aéreo registrado correctamente.');

        // Limpieza del formulario (opcional)
        $this->reset(['ano_mes','nombre_evento','duracion','n_folio','documento']);

        // Redirigir a un listado real (ajusta al nombre que tengas en web.php)
        return redirect()->route('cursos-aereo.index');
    }
}
