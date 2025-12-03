<?php

namespace App\Livewire\Caero;

use App\Models\CursoAero;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class CaeroIndex extends Component
{
    use WithPagination;

    public string $buscar = '';
    public string $orden = 'created_at';
    public string $dir = 'desc';

    public ?int $filter_prof_idCA = null; // filtrar por id_CAereo si quieres

    public function render()
    {
        $q = CursoAero::query();

        if ($this->buscar !== '') {
            $b = "%{$this->buscar}%";
            $q->where(function($qq) use ($b) {
                $qq->where('nombre_evento','like',$b)
                   ->orWhere('ano_mes','like',$b)
                   ->orWhere('n_folio','like',$b);
            });
        }

        if ($this->filter_prof_idCA) {
            $q->where('id_CAereo', $this->filter_prof_idCA);
        }

        $q->orderBy($this->orden, $this->dir);

        $items = $q->paginate(10);

        return view('livewire.caero.caero-index', [
            'items' => $items,
        ]);
    }

    public function ordenar(string $col)
    {
        if ($this->orden === $col) {
            $this->dir = $this->dir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->orden = $col;
            $this->dir = 'asc';
        }
    }

    public function updatingBuscar() { $this->resetPage(); }
}
