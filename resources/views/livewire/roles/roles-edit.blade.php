<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Editar Permisos') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Edita los permisos en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
    </div>

    <div>
        <a href="{{ route("roles.index")}}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
            Volver

        </a>

        <div class="w-150">
            <form wire:submit="guardar" class="mt-6 space-y-6">
                <flux:input wire:model="nombre" type="text" label="Nombre" placeholder="Añade el nombre de tu permiso" />
                <flux:checkbox.group wire:model="permisos" label="Permisos">
                    @foreach ($admin as $permisos)
                    <flux:checkbox label="{{$permisos->name}}" value="{{$permisos->name}}" checked />
                    @endforeach
            </flux:checkbox.group>
                <flux:button type="guardar" variant="primary">Guardar</flux:button>

            </form>
        </div>

    </div>
</div>
