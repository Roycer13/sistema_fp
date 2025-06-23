<?php

namespace App\Livewire\Datos;
use App\Models\Datos;
use App\Models\Documentos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;


class DatosEdit extends Component
{   public $foto,$grado,$especialidad,$nombres,
    $apellido_pat,$apellido_mat,
    $fecha_nac,$provincia,$canton,$departamento,
    $fecha_egres,$inst_egres,$carnet,$carnet_mil,
    $seguro,$tipo_sangre,$alergias,
    $estado_civil,$apellido_casada,$domicilio,
    $celular,$email,$contacto_emer,$celular_emer,$datos;
    public $id_asistencias;
    public $id_eventos;
    public $id_documentos;
    public $id_finansas;
    public $id_familiares;
    public $id_profesiones;
    public $documento,$finansas,$familiar,$profesiones;


    public function mount($id){

        $finansa = Datos::findOrFail($id);

    if (!Auth::user()->hasRole('admin') && $finansa->user_id !== Auth::id()) {
        abort(403, 'No tienes permiso para ver esta información');
    }
        $this-> datos = Datos::find($id);
        $this-> foto= $this->datos->foto;
        $this-> grado= $this->datos->grado;
        $this-> especialidad= $this->datos->especialidad;
        $this-> nombres= $this->datos->nombres;
        $this-> apellido_pat= $this->datos->apellido_pat;
        $this-> apellido_mat= $this->datos->apellido_mat;
        $this-> fecha_nac= $this->datos->fecha_nac;
        $this-> provincia= $this->datos->provincia;
        $this-> canton= $this->datos->canton;
        $this-> departamento= $this->datos->departamento;
        $this-> fecha_egres= $this->datos->fecha_egres;
        $this-> inst_egres= $this->datos->inst_egres;
        $this-> carnet= $this->datos->carnet;
        $this-> carnet_mil= $this->datos->carnet_mil;
        $this-> seguro= $this->datos->seguro;
        $this-> tipo_sangre= $this->datos->tipo_sangre;
        $this-> alergias= $this->datos->alergias;
        $this-> estado_civil= $this->datos->estado_civil;
        $this-> apellido_casada= $this->datos->apellido_casada;
        $this-> domicilio= $this->datos->domicilio;
        $this-> celular= $this->datos->celular;
        $this-> email= $this->datos->email;
        $this-> contacto_emer= $this->datos->contacto_emer;
        $this-> celular_emer= $this->datos->celular_emer;
        $this-> id_asistencias= $this->datos->id_asistencias;
        $this-> id_eventos= $this->datos->id_eventos;
        $this-> id_documentos= $this->datos->id_documentos;
        $this-> id_finansas= $this->datos->id_finansas;
        $this-> id_familiares= $this->datos->id_familiares;
        $this-> id_profesiones= $this->datos->id_profesiones;
         if (Auth::id() !== $this->datos->user_id) {
        abort(403, 'No tienes permiso para editar este dato.');
    }

    }
public function guardar() {
    $this->validate([
    "foto"=>"required",//segundo name hace referencia a el seeder
    "grado"=>"required",
    "nombres"=>"required",
    "apellido_pat"=>"required",
    "fecha_nac"=>"required",
    "provincia"=>"required",
    "canton"=>"required",
    "departamento"=>"required",
    "carnet"=>"required",
    "seguro"=>"required",
    "tipo_sangre"=>"required",
    "alergias"=>"required",
    "estado_civil"=>"required",
    "domicilio"=>"required",
    "celular"=>"required",
    "email"=>"required",
    "contacto_emer"=>"required",
    "celular_emer"=>"required",
    "id_asistencias"=>"required",
    "id_eventos"=>"required",
    "id_documentos"=>"required",
    "id_finansas"=>"required",
    "id_familiares"=>"required",
    "id_profesiones"=>"required",
    ]);
        $this->datos->foto=$this->foto;
        $this->datos->grado=$this->grado;
        $this->datos->especialidad=$this->especialidad;
        $this->datos->nombres=$this->nombres;
        $this->datos->apellido_pat=$this->apellido_pat;
        $this->datos->apellido_mat=$this->apellido_mat;
        $this->datos->fecha_nac=$this->fecha_nac;
        $this->datos->provincia=$this->provincia;
        $this->datos->departamento=$this->departamento;
        $this->datos->fecha_egres=$this->fecha_egres;
        $this->datos->inst_egres=$this->inst_egres;
        $this->datos->carnet=$this->carnet;
        $this->datos->carnet_mil=$this->carnet_mil;
        $this->datos->seguro=$this->seguro;
        $this->datos->tipo_sangre=$this->tipo_sangre;
        $this->datos->alergias=$this->alergias;
        $this->datos->estado_civil=$this->estado_civil;
        $this->datos->apellido_casada=$this->apellido_casada;
        $this->datos->domicilio=$this->domicilio;
        $this->datos->celular=$this->celular;
        $this->datos->email=$this->email;
        $this->datos->contacto_emer=$this->contacto_emer;
        $this->datos->celular_emer=$this->celular_emer;
        $this->datos->id_asistencias=$this->id_asistencias;
        $this->datos->id_eventos=$this->id_eventos;
        $this->datos->id_documentos=$this->id_documentos;
        $this->datos->id_finansas=$this->id_finansas;
        $this->datos->id_familiares=$this->id_familiares;
        $this->datos->id_profesiones=$this->id_profesiones;
        $this->datos->save();
    return to_route("datos.index")->with("success","tus datos personales se han modificado");
}
    public function render()
    {
        return view('livewire.datos.datos-edit');
    }

}
