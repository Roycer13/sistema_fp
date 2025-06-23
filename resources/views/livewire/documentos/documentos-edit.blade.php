<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Editar Documentos') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Edita los documentos en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
     @livewireStyles
@livewireScripts

    </div>

    <div>
        <a href="{{ route("documentos.index")}}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
            Volver

        </a>

        <div class="w-150">
            <form wire:submit.prevent="guardar" enctype="multipart/form-data">

    <div class="form-group my-3">

        <flux:input id="carnetFile" wire:model="carnetFile" type="file" wire:model="carnetFile" label="Carnet (PDF Requerido):"/>
        @error('carnetFile') <span class="text-red-500">{{ $message }}</span> @enderror

    </div>

    <div class="form-group my-3">
        <flux:input id="tituloFile" wire:model="tituloFile" type="file" wire:model="tituloFile" label="Título (PDF/DOC Requerido):"/>
        @error('tituloFile') <span class="text-red-500">{{ $message }}</span>@enderror
        <div wire:loading wire:target="tituloFile">Subiendo título...</div>
    </div>

    <div class="form-group my-3">
        <flux:input id="contratoFile" wire:model="contratoFile" type="file" wire:model="contratoFile" label="Contrato (PDF/DOC Opcional):"/>
        @error('contratoFile') <span class="text-red-500">{{ $message }}</span>@enderror
        <div wire:loading wire:target="contratoFile">Subiendo contrato...</div>
    </div>

    <div class="form-group my-3">
        <flux:input id="libretaFile" wire:model="libretaFile" type="file" wire:model="libretaFile" label="Libreta (PDF/Imagen Opcional):"/>
        @error('libretaFile') <span class="text-red-500">{{ $message }}</span> @enderror
        <div wire:loading wire:target="libretaFile">Subiendo libreta...</div>
    </div>

    <div class="form-group my-3">
        <flux:input id="croquisFile" wire:model="croquisFile" type="file" wire:model="croquisFile" label="Croquis (PDF/Imagen Requerido):"/>
        @error('croquisFile') <span class="text-red-500">{{ $message }}</span>@enderror
        <div wire:loading wire:target="croquisFile">Subiendo croquis...</div>
    </div>

    {{-- Campos para imágenes --}}
    <div class="form-group my-3">
        <flux:input id="imgFuncionFile" wire:model="imgFuncionFile" type="file" wire:model="imgFuncionFile" label="Documento de Funcion:"/>
        @error('imgFuncionFile') <span class="text-red-500">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group my-3">
        <flux:input id="imgMemoFile" wire:model="imgMemoFile" type="file" wire:model="imgMemoFile" label="Memorandums (PDF Requerido):"/>
        @error('imgMemoFile') <span class="text-red-500">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group my-3">
        <flux:input id="imgInicialFile" wire:model="imgInicialFile" type="file" wire:model="imgInicialFile" label="Memorandums iniciales (PDF Requerido):"/>
        @error('imgInicialFile') <span class="text-red-500">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group my-3">
        <flux:input id="imgRecurrenteFile" wire:model="imgRecurrenteFile" type="file" wire:model="imgRecurrenteFile" label="Memorandums recurrentes (PDF Opcional):"/>
        @error('imgRecurrenteFile') <span class="text-red-500">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group my-3">
        <flux:input id="imgOtroFile" wire:model="imgOtroFile" type="file" wire:model="imgOtroFile" label="Otras Documentos (Opcional):"/>
        @error('imgOtroFile') <span class="text-red-500">{{ $message }}</span>
        @enderror
    </div>

                <flux:button type="guardar" variant="primary">Guardar Documentos</flux:button>

</form>
        </div>

    </div>
</div>
