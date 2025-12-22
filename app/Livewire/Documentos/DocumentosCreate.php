<?php
namespace App\Livewire\Documentos;

use App\Models\Documentos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class DocumentosCreate extends Component
{
    use WithFileUploads;

    public $carnetFile, $tituloFile, $contratoFile, $libretaFile, $croquisFile;
    public $imgFuncionFile, $imgMemoFile, $imgInicialFile, $imgRecurrenteFile, $imgOtroFile;

    protected $rules = [
        'carnetFile' => 'required|file|mimes:pdf|max:2048',
        'tituloFile' => 'required|file|mimes:pdf,doc,docx|max:2048',
        'contratoFile' => 'required|file|mimes:pdf|max:5120',
        'libretaFile' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'croquisFile' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'imgFuncionFile' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'imgMemoFile' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'imgInicialFile' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ];

    protected $messages = [
        'carnetFile.required' => 'El archivo PDF del carnet es obligatorio.',
        'tituloFile.required' => 'El archivo PDF del título es obligatorio.',
        'croquisFile.required' => 'El archivo PDF del croquis es obligatorio.',
        'imgMemoFile.required' => 'El archivo PDF del memorandum es obligatorio.',
        'imgInicialFile.required' => 'El archivo PDF del memorandum inicial es obligatorio.',
        'contratoFile.required'  => 'El contrato en formato PDF es obligatorio.',
        'contratoFile.mimes'     => 'El contrato debe estar en formato PDF.',
    ];

    public function render()
    {
        return view('livewire.documentos.documentos-create');
    }

    public function guardar()
    {
        $this->validate();
        $dataParaGuardar = [];

        // Subir archivos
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
            $dataParaGuardar['img_funcion'] = $this->imgFuncionFile->storeAs('documentos_uploads/memorandums', $nombre, 'public');
        }

        if ($this->imgMemoFile) {
            $nombre = time() . '_memo.' . $this->imgMemoFile->extension();
            $dataParaGuardar['img_memo'] = $this->imgMemoFile->storeAs('documentos_uploads/memorandums', $nombre, 'public');
        }

        if ($this->imgInicialFile) {
            $nombre = time() . '_inicial.' . $this->imgInicialFile->extension();
            $dataParaGuardar['img_inicial'] = $this->imgInicialFile->storeAs('documentos_uploads/memorandums', $nombre, 'public');
        }

        if ($this->imgRecurrenteFile) {
            $nombre = time() . '_recurrente.' . $this->imgRecurrenteFile->extension();
            $dataParaGuardar['img_recurrente'] = $this->imgRecurrenteFile->storeAs('documentos_uploads/memorandums', $nombre, 'public');
        }

        if ($this->imgOtroFile) {
            $nombre = time() . '_otro.' . $this->imgOtroFile->extension();
            $dataParaGuardar['img_otro'] = $this->imgOtroFile->storeAs('documentos_uploads/memorandums', $nombre, 'public');
        }

        if (Auth::check()) {
            $dataParaGuardar['user_id'] = Auth::id();
        }

        // Verificar que hay datos antes de crear el registro
        if (!empty($dataParaGuardar) && isset($dataParaGuardar['user_id'])) {
            // Guardar en la base de datos
            $documento = Documentos::create($dataParaGuardar);
            Documentos::create($dataParaGuardar);
            if ($documento->contrato) {
                try {
                    app(\App\Services\ContractOcrService::class)->process($documento);
                } catch (\Throwable $e) {
                    // sin \Log, usamos logger()
                    logger()->error('Error OCR contrato al crear documentos', [
                        'message'      => $e->getMessage(),
                        'documento_id' => $documento->id,
                    ]);
                }
            }
            session()->flash('message', 'Documentos guardados exitosamente.');
            return redirect()->route("documentos.index");
        } else {
            session()->flash('error', 'No se proporcionaron archivos o no se pudo identificar al usuario.');
        }

    }
}
