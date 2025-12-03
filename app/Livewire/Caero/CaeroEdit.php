<?php

namespace App\Livewire\Caero;

use App\Models\CursoAero;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class  CaeroEdit extends Component
{
    use WithFileUploads;

    public CursoAero $curso;

    public ?string $ano_mes = null;
    public ?string $nombre_evento = null;
    public ?string $duracion = null;
    public ?string $n_folio = null;

    public $nuevoDocumento;

    protected function rules()
    {
        return [
            'ano_mes'        => 'nullable|regex:/^\d{4}\-\d{2}$/',
            'nombre_evento'  => 'required|string|max:255',
            'duracion'       => 'nullable|string|max:255',
            'n_folio'        => 'nullable|string|max:255',
            'nuevoDocumento' => 'nullable|file|mimes:pdf|max:20480',
        ];
    }

    public function mount(int $id)
    {
        $this->curso = CursoAero::findOrFail($id);

        $this->ano_mes       = $this->curso->ano_mes;
        $this->nombre_evento = $this->curso->nombre_evento;
        $this->duracion      = $this->curso->duracion;
        $this->n_folio       = $this->curso->n_folio;
    }

    public function render()
    {
        return view('livewire.cursos_aero.cursos_aero-edit');
    }

    public function actualizar()
    {
        $data = $this->validate();

        if ($this->nuevoDocumento) {
            if ($this->curso->documento) {
                Storage::disk('public')->delete($this->curso->documento);
            }
            $nombre = time().'_aereo.pdf';
            $data['documento'] = $this->nuevoDocumento->storeAs('cursos/aereo', $nombre, 'public');
        }

        $this->curso->update($data);

        session()->flash('success','Curso Aéreo actualizado.');
        return redirect()->route('cursos_aero.index');
    }
}
