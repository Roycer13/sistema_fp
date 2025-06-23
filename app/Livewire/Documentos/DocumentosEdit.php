<?php

namespace App\Livewire\Documentos;

use App\Models\Documentos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DocumentosEdit extends Component
{
    public $documento, $carnet,$croquis,$titulo,$contrato,$libreta,
    $img_funcion,$img_memo,$img_inicial,$img_recurrente,
    $img_otro;
    public function mount($id){
        $documento = Documentos::find($id);

    if (!Auth::user()->hasRole('admin') && $documento->user_id !== Auth::id()) {
        abort(403, 'No tienes permiso para ver esta información');
    }
        $this-> documento = Documentos::find($id);
        $this-> carnet= $this->documento->carnet;
        $this-> croquis= $this->documento->croquis;
        $this-> titulo= $this->documento->titulo;
        $this-> contrato= $this->documento->contrato;
        $this-> libreta= $this->documento->libreta;
        $this-> img_funcion= $this->documento->img_funcion;
        $this-> img_memo= $this->documento->img_memo;
        $this-> img_inicial= $this->documento->img_inicial;
        $this-> img_recurrente= $this->documento->img_recurrente;
        $this-> img_otro= $this->documento->img_otro;

    }
    public function guardar() {
    $this->validate([
    "carnet"=>"required",//segundo name hace referencia a el seeder
    "croquis"=>"required",
    "titulo"=>"required",
    "img_funcion"=>"required",
    ]);
        $this->documento->carnet=$this->carnet;
        $this->documento->croquis=$this->croquis;
        $this->documento->contrato=$this->contrato;
        $this->documento->img_funcion=$this->img_funcion;
        $this->documento->img_memo=$this->img_memo;
        $this->documento->img_inicial=$this->img_inicial;
        $this->documento->img_recurrente=$this->img_recurrente;
        $this->documento->img_otro=$this->img_otro;
        $this->documento->save();
        return to_route("documentos.index")->with("success","el documento ha sido modificado");
    }
    public function render()
    {
        return view('livewire.documentos.documentos-edit');
    }
}
