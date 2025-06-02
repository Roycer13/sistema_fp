<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Editar tu informacion') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Edita tu informacion en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
    </div>

    <div>
        <a href="{{ route("finansas.index")}}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
            Volver

        </a>

        <div class="w-150">
            <form wire:submit="guardar" class="mt-6 space-y-6">
                <flux:input wire:model="institucion" type="text" label="Intitucion financiera" placeholder="Añade tu informacion" />
                <flux:input wire:model="cuenta" type="text" label="Cuenta financiera" placeholder="Añade la informacion" />                
                <flux:button type="guardar" variant="primary">Guardar</flux:button>

            </form>
        </div>

    </div>
</div>