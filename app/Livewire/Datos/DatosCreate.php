<?php

namespace App\Livewire\Datos;

use App\Models\Datos;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;

class DatosCreate extends Component
{
    use WithFileUploads;

    // --- Propiedades para el formulario ---
    // Usaremos un solo nombre de propiedad para el archivo de la foto
    public $fotoFile;

    // Propiedades para los campos de texto
    public $grado, $especialidad, $nombres, $apellido_pat, $apellido_mat,
           $fecha_nac, $provincia, $canton, $departamento, $fecha_egres,
           $inst_egres, $carnet, $carnet_mil, $seguro, $tipo_sangre,
           $alergias, $estado_civil, $apellido_casada, $domicilio,
           $celular, $email, $contacto_emer, $celular_emer;

    // No necesitas propiedades públicas para los IDs si los vas a obtener justo antes de guardar

    public function render()
    {
        return view('livewire.datos.datos-create');
    }

    public function guardar()
    {
    $this->user_id = Auth::id(); // Asignar user_id actual

     $user = Auth::user()->load([
        'documentos',
        'finansas',
        'familiares',
        'profesiones',
        'asistencias',
        'eventos'
    ]);

    // Obtener TODOS los IDs requeridos
    $this->id_documentos = optional($user->documentos)->id;
    $this->id_finansas = optional($user->finansas)->id;
    $this->id_familiares = optional($user->familiares)->id;
    $this->id_profesiones = optional($user->profesiones)->id;
    $this->id_asistencias = optional($user->asistencias)->id; // Nuevo
    $this->id_eventos = optional($user->eventos)->id; // Nuevo


        // --- Guardado de Archivos ---
        $fotoPath = null;
        if ($this->fotoFile) {
            $nombre = time() . '_foto.' . $this->fotoFile->extension();
            // La ruta devuelta por storeAs se guardará en la base de datos
            $fotoPath = $this->fotoFile->storeAs('datos_uploads/fotos', $nombre, 'public');
        }
try {
        // --- Creación del Registro en la Base de Datos ---
        Datos::create([
            "user_id"           => $user->id, // Asignamos el ID del usuario actual
            "foto"              => $fotoPath, // Guardamos la RUTA del archivo
            "grado"             => $this->grado,
            "especialidad"      => $this->especialidad,
            "nombres"           => $this->nombres,
            "apellido_pat"      => $this->apellido_pat,
            "apellido_mat"      => $this->apellido_mat,
            "fecha_nac"         => $this->fecha_nac,
            "provincia"         => $this->provincia,
            "canton"            => $this->canton,
            "departamento"      => $this->departamento,
            "fecha_egres"       => $this->fecha_egres,
            "inst_egres"        => $this->inst_egres,
            "carnet"            => $this->carnet,
            "carnet_mil"        => $this->carnet_mil,
            "seguro"            => $this->seguro,
            "tipo_sangre"       => $this->tipo_sangre,
            "alergias"          => $this->alergias,
            "estado_civil"      => $this->estado_civil,
            "apellido_casada"   => $this->apellido_casada,
            "domicilio"         => $this->domicilio,
            "celular"           => $this->celular,
            "email"             => $this->email,
            "contacto_emer"     => $this->contacto_emer,
            "celular_emer"      => $this->celular_emer,
            // Asignamos los IDs obtenidos de los modelos relacionados
            "id_documentos" => $this->id_documentos,
            "id_finansas" => $this->id_finansas,
            "id_familiares" => $this->id_familiares,
            "id_profesiones" => $this->id_profesiones,
            "id_asistencias" => null, // Nuevo
            "id_eventos" => null, // Nuevo
            "user_id" => $this->user_id, // Asignar usuario
        ]);
    }catch (\Exception $e) {
    session()->flash('error', 'Error: '. $e->getMessage());
    return;
    }
        session()->flash('message', '✅ Tu información se ha añadido correctamente');
        // Usa to_route() que ya tienes, es la forma moderna en Laravel 9+
        return to_route("datos.index");
    }
}
