<?php

namespace App\Livewire\Documentos;

use App\Models\Documentos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;


class DocumentosCreate extends Component
{
    use WithFileUploads;

    public $carnetFile;
    public $tituloFile;
    public $contratoFile;
    public $libretaFile;
    public $croquisFile;

    public $imgFuncionFile;
    public $imgMemoFile;
    public $imgInicialFile;
    public $imgRecurrenteFile;
    public $imgOtroFile;

     protected $rules = [
        'carnetFile' => 'required|file|mimes:pdf|max:2048',
        'tituloFile' => 'required|file|mimes:pdf,doc,docx|max:2048',
        'contratoFile' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        'libretaFile' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'croquisFile' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'imgFuncionFile' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'imgMemoFile' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'imgInicialFile' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'imgRecurrenteFile' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'imgOtroFile' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ];
    protected $messages = [
        'carnetFile.required' => 'El archivo PDF del carnet es obligatorio.',
        'carnetFile.mimes' => 'El carnet debe ser un archivo PDF.',
        'carnetFile.max' => 'El PDF del carnet no debe exceder los 2MB.',
        'tituloFile.required' => 'El archivo PDF del titulo es obligatorio.',
        'tituloFile.mimes' => 'El titulo debe ser un archivo PDF.',
        'tituloFile.max' => 'El PDF del titulo no debe exceder los 2MB.',
        'croquisFile.required' => 'El archivo PDF del croquis es obligatorio.',
        'croquisFile.mimes' => 'El croquis debe ser un archivo PDF.',
        'croquisFile.max' => 'El PDF del croquis no debe exceder los 2MB.',
        'imgMemoFile.required' => 'El archivo PDF del memorandum es obligatorio.',
        'imgMemoFile.mimes' => 'El memorandum debe ser un archivo PDF.',
        'imgMemoFile.max' => 'El PDF del memorandum no debe exceder los 2MB.',
        'imgInicialFile.required' => 'El archivo PDF del memorandum inicial es obligatorio.',
        'imgInicialFile.mimes' => 'El memorandum inicial debe ser un archivo PDF.',
        'imgInicialFile.max' => 'El PDF del memorandum inicial no debe exceder los 2MB.',
    ];
    public function render()
    {
        return view('livewire.documentos.documentos-create');
    }
    public function guardar() {

    $this->validate();
    $dataParaGuardar = [];

        if ($this->carnetFile) {
            $nombre = time() . '_carnet.' . $this->carnetFile->extension();
            $dataParaGuardar['carnet'] = $this->carnetFile->storeAs('documentos_uploads/carnets', $nombre, 'public');
        }
        if ($this->tituloFile) {
            $nombre = time() . '_titulo.' . $this->tituloFile->extension();
            $dataParaGuardar['titulo'] = $this->tituloFile->storeAs('documentos_uploads/titulos', $nombre, 'public');
        }
        if ($this->contratoFile) {
            $nombre = time() . '_contrato.' . $this->contratoFile->extension();
            $dataParaGuardar['contrato'] = $this->contratoFile->storeAs('documentos_uploads/contratos', $nombre, 'public');
        }
        if ($this->libretaFile) {
            $nombre = time() . '_libreta.' . $this->libretaFile->extension();
            $dataParaGuardar['libreta'] = $this->libretaFile->storeAs('documentos_uploads/libretas', $nombre, 'public');
        }
        if ($this->croquisFile) {
            $nombre = time() . '_croquis.' . $this->croquisFile->extension();
            $dataParaGuardar['croquis'] = $this->croquisFile->storeAs('documentos_uploads/croquis', $nombre, 'public');
        }

        if ($this->imgFuncionFile) {
            $nombre = time() . '_funcion.' . $this->imgFuncionFile->extension();
            $dataParaGuardar['img_funcion'] = $this->imgFuncionFile->storeAs('documentos_uploads/imagenes', $nombre, 'public');
        }
        if ($this->imgMemoFile) {
            $nombre = time() . '_memo.' . $this->imgMemoFile->extension();
            $dataParaGuardar['img_memo'] = $this->imgMemoFile->storeAs('documentos_uploads/imagenes', $nombre, 'public');
        }
        if ($this->imgInicialFile) {
            $nombre = time() . '_inicial.' . $this->imgInicialFile->extension();
            $dataParaGuardar['img_inicial'] = $this->imgInicialFile->storeAs('documentos_uploads/imagenes', $nombre, 'public');
        }
        if ($this->imgRecurrenteFile) {
            $nombre = time() . '_recurrente.' . $this->imgRecurrenteFile->extension();
            $dataParaGuardar['img_recurrente'] = $this->imgRecurrenteFile->storeAs('documentos_uploads/imagenes', $nombre, 'public');
        }
        if ($this->imgOtroFile) {
            $nombre = time() . '_otro.' . $this->imgOtroFile->extension();
            $dataParaGuardar['img_otro'] = $this->imgOtroFile->storeAs('documentos_uploads/imagenes', $nombre, 'public');
        }

        // Si tienes una columna user_id y quieres asociar el documento al usuario actual:
        // if (auth()->check()) {
        //     $dataParaGuardar['user_id'] = auth()->id();
        // }

        //dd($dataParaGuardar); // Descomenta para depurar antes de guardar

         // Si tienes una columna user_id y quieres asociar el documento al usuario actual:


         if (!empty($dataParaGuardar)) { // Solo crea el registro si hay algo que guardar

            Documentos::create($dataParaGuardar);

            session()->flash('message', 'Documentos guardados exitosamente.');
        return redirect()->route("documentos.index");
        } else {
            session()->flash('error', 'No se proporcionaron datos o archivos para guardar.'); // O un mensaje más específico
        }

}


}
