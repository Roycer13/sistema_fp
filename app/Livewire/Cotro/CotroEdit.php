<?php

namespace App\Livewire\Cotro;

use App\Models\CursoOtro;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class CotroEdit extends Component
{
    use WithFileUploads;

    public CursoOtro $curso;

    public ?int $id_COtro = null;
    public ?string $ano_mes = null;
    public ?string $nombre_evento = null;
    public ?string $duracion = null;
    public ?string $n_folio = null;

    public $nuevoDocumento;

    protected function rules()
    {
        return [
            'id_COtro'       => 'required|integer|exists:profesiones,id_COtro',
            'ano_mes'        => 'nullable|regex:/^\d{4}\-\d{2}$/',
            'nombre_evento'  => 'required|string|max:255',
            'duracion'       => 'nullable|string|max:255',
            'n_folio'        => 'nullable|string|max:255',
            'nuevoDocumento' => 'nullable|file|mimes:pdf|max:20480',
        ];
    }

    public function mount(int $id)
    {
        $this->curso = CursoOtro::findOrFail($id);

        $this->id_COtro      = $this->curso->id_COtro;
        $this->ano_mes       = $this->curso->ano_mes;
        $this->nombre_evento = $this->curso->nombre_evento;
        $this->duracion      = $this->curso->duracion;
        $this->n_folio       = $this->curso->n_folio;
    }

    public function render()
    {
        return view('livewire.cotro.cotro-edit');
    }

    public function actualizar()
    {
        $data = $this->validate();

        if ($this->nuevoDocumento) {
            if ($this->curso->documento) {
                Storage::disk('public')->delete($this->curso->documento);
            }
            $nombre = time().'_otro.pdf';
            $data['documento'] = $this->nuevoDocumento->storeAs('cursos/otro', $nombre, 'public');
        }

        $this->curso->update($data);

        session()->flash('success','Curso (Otro) actualizado.');
        return redirect()->route('cotro.cotro-index');
    }
}
