<?php

namespace App\Livewire\Documentos;

use App\Models\Documentos;
use App\Services\ContractOcrService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class DocumentosEdit extends Component
{
    use WithFileUploads;

    public Documentos $documento;

    // Nuevos archivos (edición)
    public $carnetFile, $tituloFile, $contratoFile, $libretaFile, $croquisFile;
    public $imgFuncionFile, $imgMemoFile, $imgInicialFile, $imgRecurrenteFile, $imgOtroFile;
    protected function rules(): array
    {
        return [
            'carnetFile'        => 'nullable|file|mimes:pdf|max:2048',
            'tituloFile'        => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'contratoFile'      => 'nullable|file|mimes:pdf|max:5120',
            'libretaFile'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'croquisFile'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'imgFuncionFile'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'imgMemoFile'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'imgInicialFile'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'imgRecurrenteFile' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'imgOtroFile'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];
    }

    protected $messages = [
        'carnetFile.mimes'   => 'El carnet debe ser un PDF.',
        'tituloFile.mimes'   => 'El título debe ser PDF, DOC o DOCX.',
        'contratoFile.mimes' => 'El contrato debe estar en formato PDF.',
    ];

    public function mount($id): void
    {
        $documento = Documentos::findOrFail($id);

        if (!Auth::user()->hasRole('admin') && $documento->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para editar esta información');
        }

        $this->documento = $documento;
    }

    public function guardar(ContractOcrService $ocrService)
    {
        // 1) Validación de tipos/tamaños
        $this->validate();

        // 2) Validación manual de que existan los obligatorios (como en create)
        $erroresExtra = false;

        if (!$this->documento->carnet && !$this->carnetFile) {
            $this->addError('carnetFile', 'El archivo PDF del carnet es obligatorio.');
            $erroresExtra = true;
        }

        if (!$this->documento->titulo && !$this->tituloFile) {
            $this->addError('tituloFile', 'El archivo del título es obligatorio.');
            $erroresExtra = true;
        }

        if (!$this->documento->croquis && !$this->croquisFile) {
            $this->addError('croquisFile', 'El archivo del croquis es obligatorio.');
            $erroresExtra = true;
        }

        if (!$this->documento->img_memo && !$this->imgMemoFile) {
            $this->addError('imgMemoFile', 'El archivo del memorandum es obligatorio.');
            $erroresExtra = true;
        }

        if (!$this->documento->img_inicial && !$this->imgInicialFile) {
            $this->addError('imgInicialFile', 'El archivo del memorandum inicial es obligatorio.');
            $erroresExtra = true;
        }

        if (!$this->documento->contrato && !$this->contratoFile) {
            $this->addError('contratoFile', 'El contrato en formato PDF es obligatorio.');
            $erroresExtra = true;
        }

        if ($erroresExtra) {
            // hay errores adicionales, no seguimos
            return;
        }

        $doc = $this->documento;
        $contratoOriginal = $doc->contrato;

        // 3) Reemplazar archivos si se cargó uno nuevo
        if ($this->carnetFile) {
            $nombre = time() . '_carnet.' . $this->carnetFile->extension();
            $doc->carnet = $this->carnetFile->storeAs('documentos_uploads/carnets', $nombre, 'public');
        }

        if ($this->tituloFile) {
            $nombre = time() . '_titulo.' . $this->tituloFile->extension();
            $doc->titulo = $this->tituloFile->storeAs('documentos_uploads/titulos', $nombre, 'public');
        }

        if ($this->contratoFile) {
            $nombre = time() . '_contrato.' . $this->contratoFile->extension();
            $doc->contrato = $this->contratoFile->storeAs('documentos_uploads/contratos', $nombre, 'public');
        }

        if ($this->libretaFile) {
            $nombre = time() . '_libreta.' . $this->libretaFile->extension();
            $doc->libreta = $this->libretaFile->storeAs('documentos_uploads/libretas', $nombre, 'public');
        }

        if ($this->croquisFile) {
            $nombre = time() . '_croquis.' . $this->croquisFile->extension();
            $doc->croquis = $this->croquisFile->storeAs('documentos_uploads/croquis', $nombre, 'public');
        }

        if ($this->imgFuncionFile) {
            $nombre = time() . '_funcion.' . $this->imgFuncionFile->extension();
            $doc->img_funcion = $this->imgFuncionFile->storeAs('documentos_uploads/memorandums', $nombre, 'public');
        }

        if ($this->imgMemoFile) {
            $nombre = time() . '_memo.' . $this->imgMemoFile->extension();
            $doc->img_memo = $this->imgMemoFile->storeAs('documentos_uploads/memorandums', $nombre, 'public');
        }

        if ($this->imgInicialFile) {
            $nombre = time() . '_inicial.' . $this->imgInicialFile->extension();
            $doc->img_inicial = $this->imgInicialFile->storeAs('documentos_uploads/memorandums', $nombre, 'public');
        }

        if ($this->imgRecurrenteFile) {
            $nombre = time() . '_recurrente.' . $this->imgRecurrenteFile->extension();
            $doc->img_recurrente = $this->imgRecurrenteFile->storeAs('documentos_uploads/memorandums', $nombre, 'public');
        }

        if ($this->imgOtroFile) {
            $nombre = time() . '_otro.' . $this->imgOtroFile->extension();
            $doc->img_otro = $this->imgOtroFile->storeAs('documentos_uploads/memorandums', $nombre, 'public');
        }

        $doc->save();

        // 4) Si el contrato cambió, reprocesamos OCR
        if ($doc->contrato && $doc->contrato !== $contratoOriginal) {
            try {
                $ocrService->process($doc);
            } catch (\Throwable $e) {
                logger()->error('Error OCR contrato al editar documentos', [
                    'message'      => $e->getMessage(),
                    'documento_id' => $doc->id,
                ]);
            }
        }

        session()->flash('success', 'Los documentos se actualizaron correctamente.');
        return redirect()->route('documentos.index');
    }

    public function render()
    {
        return view('livewire.documentos.documentos-edit');
    }
}
