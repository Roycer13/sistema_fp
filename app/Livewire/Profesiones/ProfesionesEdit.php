<?php

namespace App\Livewire\Profesiones;

use App\Models\Profesiones;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProfesionesEdit extends Component
{
    public $profesion,$cargo,$grado_aca,$descripcion,
    $gestion,$instituto,$ciudad_pais,$folio_g,
    $titulo1,$descripcion1,$gestion1,
    $instituto1,$ciudad_pais1,$folio_g1,
    $titulo2,$descripcion2,$gestion2,
    $instituto2,$ciudad_pais2,$folio_g2,
    $xp_desde,$xp_hasta,$xp_cargo,
    $xp_nom_empre,$motivo,$xp_folio,$profesiones;

    public function mount($id){
        $finansa = Profesiones::findOrFail($id);

    if (!Auth::user()->hasRole('admin') && $finansa->user_id !== Auth::id()) {
        abort(403, 'No tienes permiso para ver esta información');
    }
        $this-> profesiones = Profesiones::find($id);
        $this-> profesion= $this->profesiones->profesion;
        $this-> cargo= $this->profesiones->cargo;
        $this-> grado_aca= $this->profesiones->grado_aca;
        $this-> descripcion= $this->profesiones->descripcion;
        $this-> gestion= $this->profesiones->gestion;
        $this-> instituto= $this->profesiones->instituto;
        $this-> ciudad_pais= $this->profesiones->ciudad_pais;
        $this-> folio_g= $this->profesiones->folio_g;
        $this-> titulo1= $this->profesiones->titulo1;
        $this-> descripcion1= $this->profesiones->descripcion1;
        $this-> gestion1= $this->profesiones->gestion1;
        $this-> instituto1= $this->profesiones->instituto1;
        $this-> ciudad_pais1= $this->profesiones->ciudad_pais1;
        $this-> folio_g1= $this->profesiones->folio_g1;
        $this-> titulo2= $this->profesiones->titulo2;
        $this-> descripcion2= $this->profesiones->descripcion2;
        $this-> gestion2= $this->profesiones->gestion2;
        $this-> instituto2= $this->profesiones->instituto2;
        $this-> ciudad_pais2= $this->profesiones->ciudad_pais2;
        $this-> folio_g2= $this->profesiones->folio_g2;
        $this-> xp_desde= $this->profesiones->xp_desde;
        $this-> xp_hasta= $this->profesiones->xp_hasta;
        $this-> xp_cargo= $this->profesiones->gestioxp_cargon1;
        $this-> xp_nom_empre= $this->profesiones->xp_nom_empre;
        $this-> motivo= $this->profesiones->motivo;
        $this-> xp_folio= $this->profesiones->xp_folio;

    }
    public function guardar() {
    $this->validate([
    "profesion"=>"required",
    "cargo"=>"required",
    "grado_aca"=>"required",
    "descripcion"=>"required",
    "gestion"=>"required",
    "instituto"=>"required",
    "ciudad_pais"=>"required",
    ]);
        $this->profesiones->profesion=$this->profesion;
        $this->profesiones->cargo=$this->cargo;
        $this->profesiones->grado_aca=$this->grado_aca;
        $this->profesiones->descripcion=$this->descripcion;
        $this->profesiones->gestion=$this->gestion;
        $this->profesiones->instituto=$this->instituto;
        $this->profesiones->ciudad_pais=$this->ciudad_pais;
        $this->profesiones->folio_g=$this->folio_g;
        $this->profesiones->titulo1=$this->titulo1;
        $this->profesiones->descripcion1=$this->descripcion1;
        $this->profesiones->gestion1=$this->gestion1;
        $this->profesiones->instituto1=$this->instituto1;
        $this->profesiones->ciudad_pais1=$this->ciudad_pais1;
        $this->profesiones->folio_g1=$this->folio_g1;
        $this->profesiones->titulo2=$this->titulo2;
        $this->profesiones->descripcion2=$this->descripcion2;
        $this->profesiones->gestion2=$this->gestion2;
        $this->profesiones->instituto2=$this->instituto2;
        $this->profesiones->ciudad_pais2=$this->ciudad_pais2;
        $this->profesiones->folio_g2=$this->folio_g2;
        $this->profesiones->xp_desde=$this->xp_desde;
        $this->profesiones->xp_hasta=$this->xp_hasta;
        $this->profesiones->xp_cargo=$this->xp_cargo;
        $this->profesiones->xp_nom_empre=$this->xp_nom_empre;
        $this->profesiones->motivo=$this->motivo;
        $this->profesiones->xp_folio=$this->xp_folio;
        $this->profesiones->save();
        return to_route("profesiones.index")->with("success","tu informacion ha sido modificado");
    }
    public function render()
    {
        return view('livewire.profesiones.profesiones-edit');
    }
}
