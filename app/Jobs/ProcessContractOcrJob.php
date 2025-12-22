<?php

namespace App\Jobs;

use App\Models\Documentos;
use App\Services\ContractOcrService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessContractOcrJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $documentoId;

    public function __construct(int $documentoId)
    {
        $this->documentoId = $documentoId;
        $this->onQueue('ocr');
    }

    public function handle(ContractOcrService $service): void
    {
        $documento = Documentos::find($this->documentoId);

        if (! $documento) {
            return;
        }

        $service->process($documento);
    }
}
