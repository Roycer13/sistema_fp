<?php

namespace App\Livewire\Cotro;

use App\Models\CursoOtro;
use Livewire\Component;
use Livewire\WithFileUploads;

class CotroCreate extends Component
{
    use WithFileUploads;

    public ?int $id_COtro = null; // FK -> profesiones.id_COtro
    public ?string $ano_mes = null;
    public ?string $nombre_evento = null;
    public ?string $duracion = null;
    public ?string $n_folio = null;
    public $documento;

    protected $rules = [
        'id_COtro'       => 'required|integer|exists:profesiones,id_COtro',
        'ano_mes'        => 'nullable|regex:/^\d{4}\-\d{2}$/',
        'nombre_evento'  => 'required|string|max:255',
        'duracion'       => 'nullable|string|max:255',
        'n_folio'        => 'nullable|string|max:255',
        'documento'      => 'nullable|file|mimes:pdf|max:20480',
    ];

    public function render()
    {
        return view('livewire.cotro.cotro-create');
    }

    public function guardar()
    {
        $data = $this->validate();

        $ruta = null;
        if ($this->documento) {
            $nombre = time().'_otro.pdf';
            $ruta = $this->documento->storeAs('cursos/otro', $nombre, 'public');
        }

        $data['documento'] = $ruta;

        CursoOtro::create($data);

        session()->flash('success', 'Curso (Otro) registrado.');
        return redirect()->route('cursos_otro.index');
    }
}
