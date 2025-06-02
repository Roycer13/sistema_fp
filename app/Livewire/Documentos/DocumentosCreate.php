<?php

namespace App\Livewire\Documentos;

use App\Models\Documentos;
use Livewire\Component;

class DocumentosCreate extends Component
{
    public $carnet,$croquis,$titulo,$contrato,$libreta,
    $img_funcion,$img_memo,$img_inicial,$img_recurrente,
    $img_otro;
    public function render()
    {
        return view('livewire.documentos.documentos-create');
    }
    public function guardar() {
    $this->validate([
    "carnet"=>"required",//segundo name hace referencia a el seeder
    "croquis"=>"required",
    "titulo"=>"required",
    "img_funcion"=>"required",
    "img_memo"=>"required",
    "img_inicial"=>"required",

    ]);
    $documento= Documentos::create([
    "carnet"=>$this->carnet, //segundo nombre es la variable a la que se le asigna el valor
    "croquis"=>$this->croquis,
    "titulo"=>$this->titulo,
    "contrato"=>$this->contrato,
    "libreta"=>$this->libreta,
    "img_funcion"=>$this->img_funcion,
    "img_memo"=>$this->img_memo,
    "img_inicial"=>$this->img_inicial,
    "img_recurrente"=>$this->img_recurrente,
    "img_otro"=>$this->img_otro,

    ]);
    return to_route("documentos.index")->with("success","un documento se ha añadido");
}

}
