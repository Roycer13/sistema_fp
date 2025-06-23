<?php

namespace App\Livewire\Profesiones;

use App\Models\Profesiones;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProfesionesCreate extends Component
{
    public $profesion,$cargo,$grado_aca,$descripcion,
    $gestion,$instituto,$ciudad_pais,$folio_g,
    $titulo1,$descripcion1,$gestion1,
    $instituto1,$ciudad_pais1,$folio_g1,
    $titulo2,$descripcion2,$gestion2,
    $instituto2,$ciudad_pais2,$folio_g2,
    $xp_desde,$xp_hasta,$xp_cargo,
    $xp_nom_empre,$motivo,$xp_folio;
    public function render()
    {
        $query = Profesiones::query();

    if (!Auth::user()->hasRole('admin')) {
        $query->where('user_id', Auth::id());
    }

    $finansas = $query->get();
        return view('livewire.profesiones.profesiones-create');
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
    $documento= Profesiones::create([
    'user_id' => Auth::id(),
    "profesion"=>$this->profesion, //segundo nombre es la variable a la que se le asigna el valor
    "cargo"=>$this->cargo,
    "grado_aca"=>$this->grado_aca,
    "descripcion"=>$this->descripcion,
    "gestion"=>$this->gestion,
    "instituto"=>$this->instituto,
    "ciudad_pais"=>$this->ciudad_pais,
    "folio_g"=>$this->folio_g,

    "titulo1"=>$this->titulo1,
    "descripcion1"=>$this->descripcion1,
    "gestion1"=>$this->gestion1,
    "instituto1"=>$this->instituto1,
    "ciudad_pais1"=>$this->ciudad_pais1,
    "folio_g1"=>$this->folio_g1,
    "titulo2"=>$this->titulo2,
    "descripcion2"=>$this->descripcion2,
    "gestion2"=>$this->gestion2,
    "instituto2"=>$this->instituto2,
    "ciudad_pais2"=>$this->ciudad_pais2,
    "folio_g2"=>$this->folio_g2,
    "xp_desde"=>$this->xp_desde,
    "xp_hasta"=>$this->xp_hasta,
    "xp_cargo"=>$this->xp_cargo,
    "xp_nom_empre"=>$this->xp_nom_empre,
    "motivo"=>$this->motivo,
    "xp_folio"=>$this->xp_folio,
    ]);
    return to_route("profesiones.index")->with("success","tu informacion se ha añadido");
}
}
