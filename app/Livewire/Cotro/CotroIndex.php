<?php

namespace App\Livewire\Cotro;

use App\Models\CursoOtro;
use Livewire\Component;
use Livewire\WithPagination;

class  CotroIndex extends Component
{
    use WithPagination;

    public string $buscar = '';
    public string $orden = 'created_at';
    public string $dir = 'desc';
    public ?int $filter_prof_idCO = null;

    public function render()
    {
        $q = CursoOtro::query();

        if ($this->buscar !== '') {
            $b = "%{$this->buscar}%";
            $q->where(function($qq) use ($b) {
                $qq->where('nombre_evento','like',$b)
                   ->orWhere('ano_mes','like',$b)
                   ->orWhere('n_folio','like',$b);
            });
        }

        if ($this->filter_prof_idCO) {
            $q->where('id_COtro', $this->filter_prof_idCO);
        }

        $q->orderBy($this->orden, $this->dir);

        $items = $q->paginate(10);

        return view('livewire.cotro.cotro-index', compact('items'));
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
