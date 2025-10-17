<?php

namespace App\Livewire\Datos;

use App\Models\Datos;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Necesario para borrar archivos
use Livewire\Component;
use Livewire\WithFileUploads;

class DatosEdit extends Component
{
    use WithFileUploads;

    // 1. Usar una propiedad pública para el modelo entero.
    // Esto simplifica el código y la vinculación en la vista.
    public Datos $datos;
    public $grado, $especialidad, $nombres, $apellido_pat,
            $apellido_mat, $fecha_nac, $provincia,
            $canton, $departamento, $fecha_egres,$inst_egres,
            $carnet, $carnet_mil,
            $seguro, $tipo_sangre, $alergias, $estado_civil,
            $apellido_casada, $domicilio,
            $celular, $email, $contacto_emer, $celular_emer;

    // 2. Una propiedad dedicada EXCLUSIVAMENTE para el nuevo archivo de foto.
    public $newFoto;


       public function mount($id)
    {
        // 4. Cargar la instancia de Datos una sola vez.
        $this->datos = Datos::findOrFail($id);

        // 5. Lógica de autorización (como la tenías, está perfecta).
        if (!Auth::user()->hasRole('admin') && $this->datos->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver esta información');
        }
        $this-> datos = Datos::find($id);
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
    }
    // 3. Reglas de Validación (Método para Livewire v2)
    protected function rules()
    {
        return [
            // Validamos la nueva foto (es opcional 'nullable')
            'newFoto'               => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            // Validamos las propiedades del modelo 'datos'
            'grado'           => 'required|string',
            'nombres'         => 'required|string',
            'apellido_pat'    => 'required|string',
            'fecha_nac'       => 'required|date',
            'provincia'       => 'required|string',
            'canton'          => 'required|string',
            'departamento'    => 'required|string',
            'carnet'          => 'required|integer',
            'seguro'          => 'required|string',
            'tipo_sangre'     => 'required|string',
            'alergias'        => 'required|string',
            'estado_civil'    => 'required|string',
            'domicilio'       => 'required|string',
            'celular'         => 'required|integer',
            'email'           => 'required|email',
            'contacto_emer'   => 'required|string',
            'celular_emer'    => 'required|string',
            // Los campos opcionales no necesitan la regla 'required'
            'especialidad'    => 'nullable|string',
            'apellido_mat'    => 'nullable|string',
            'fecha_egres'     => 'nullable|date',
            'inst_egres'      => 'nullable|string',
            'carnet_mil'      => 'nullable|integer',
            'apellido_casada' => 'nullable|string',
        ];
    }

    public function guardar()
    {
          $this->validate();

    if ($this->newFoto) {
        if ($this->datos->foto) {
            Storage::disk('public')->delete($this->datos->foto);
        }
        $nombre = time() . '_foto.' . $this->newFoto->extension();
        $this->datos->foto = $this->newFoto->storeAs('datos_uploads/fotos', $nombre, 'public');
    }
        $this->datos->grado= $this->grado;
        $this->datos->especialidad= $this->especialidad;
        $this->datos->nombres= $this->nombres;
        $this->datos->apellido_pat= $this->apellido_pat;
        $this->datos->apellido_mat= $this->apellido_mat;
        $this->datos->fecha_nac= $this->fecha_nac;
        $this->datos->provincia= $this->provincia;
        $this->datos->canton= $this->canton;
        $this->datos->departamento= $this->departamento;
        $this->datos->fecha_egres= $this->fecha_egres;
        $this->datos->inst_egres= $this->inst_egres;
        $this->datos->carnet= $this->carnet;
        $this->datos->carnet_mil= $this->carnet_mil;
        $this->datos->seguro= $this->seguro;
        $this->datos->tipo_sangre= $this->tipo_sangre;
        $this->datos->alergias= $this->alergias;
        $this->datos->estado_civil= $this->estado_civil;
        $this->datos->apellido_casada= $this->apellido_casada;
        $this->datos->domicilio= $this->domicilio;
        $this->datos->celular= $this->celular;
        $this->datos->email= $this->email;
        $this->datos->contacto_emer= $this->contacto_emer;
        $this->datos->celular_emer= $this->celular_emer;
        $this->datos->save();

        return to_route("datos.index")->with("success","✅ Tu información se ha modificado correctamente");

    }
    public function render()
    {
        return view('livewire.datos.datos-edit');
    }
}
