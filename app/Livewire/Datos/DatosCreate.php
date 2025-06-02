<?php

namespace App\Livewire\Datos;

use App\Models\Datos;
use Livewire\Component;
use Illuminate\Http\RedirectResponse;

class DatosCreate extends Component
{
    public $foto,$grado,$especialidad,$nombres,
    $apellido_pat,$apellido_mat,
    $fecha_nac,$provincia,$canton,$departamento,
    $fecha_egres,$inst_egres,$carnet,$carnet_mil,
    $seguro,$tipo_sangre,$alergias,
    $estado_civil,$apellido_casada,$domicilio,
    $celular,$email,$contacto_emer,$celular_emer;

    public $id_asistencias;
    public $id_eventos;
    public $id_documentos;
    public $id_finansas;
    public $id_familiares;
    public $id_profesiones;
    public function render()
    {
        return view('livewire.datos.datos-create');
    }
    public function guardar() {
    $this->validate([
    "foto"=>"required",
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
    "email"=>"required|email", // Añadido validación de email
    "contacto_emer"=>"required",
    "celular_emer"=>"required",
    "id_asistencias"=>"required|integer|exists:asistencias,id", // Importante: 'exists' valida que el ID exista en la tabla
    "id_eventos"=>"required|integer|exists:eventos,id",
    "id_documentos"=>"required|integer|exists:documentos,id",
    "id_finansas"=>"required|integer|exists:finansas,id",
    "id_familiares"=>"required", // Cuidado con el nombre de tabla 'familiares' vs 'familiares'
    "id_profesiones"=>"required|integer|exists:profesiones,id",
    ]);
    $dato= Datos::create([
    "foto"=>$this->foto,
    "grado"=>$this->grado,
    "especialidad"=>$this->especialidad,
    "nombres"=>$this->nombres,
    "apellido_pat"=>$this->apellido_pat,
    "apellido_mat"=>$this->apellido_mat,
    "fecha_nac"=>$this->fecha_nac,
    "provincia"=>$this->provincia,
    "canton"=>$this->canton,
    "departamento"=>$this->departamento,
    "fecha_egres"=>$this->fecha_egres,
    "inst_egres"=>$this->inst_egres,
    "carnet"=>$this->carnet,
    "carnet_mil"=>$this->carnet_mil,
    "seguro"=>$this->seguro,
    "tipo_sangre"=>$this->tipo_sangre,
    "alergias"=>$this->alergias,
    "estado_civil"=>$this->estado_civil,
    "apellido_casada"=>$this->apellido_casada,
    "domicilio"=>$this->domicilio,
    "celular"=>$this->celular,
    "email"=>$this->email,
    "contacto_emer"=>$this->contacto_emer,
    "celular_emer"=>$this->celular_emer,
    "id_asistencias"=>$this->id_asistencias,
    "id_eventos"=>$this->id_eventos,
    "id_documentos"=>$this->id_documentos,
    "id_finansas"=>$this->id_finansas,
    "id_familiares"=>$this->id_familiares,
    "id_profesiones"=>$this->id_profesiones,
    ]);

    return to_route("datos.index")->with("success","tu informacion se ha añadido");
    }
}
