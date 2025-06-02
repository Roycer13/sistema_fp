<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Editar informacion inicial del Usuarios') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Edita a los usuarios en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
    </div>

    <div>
        <a href="{{ route("users.index")}}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
            Volver

        </a>

        <div class="w-150">
            <form wire:submit="guardar" class="mt-6 space-y-6">
                <flux:input wire:model="nombre" type="text" label="Nombre" placeholder="Modifica tu nombre" />
                <flux:input wire:model="email" type="email" label="Email" placeholder="Modifica tu correo" />
                <flux:input wire:model="pass" type="password" label="Contraseña" viewable />
                <flux:input wire:model="confirm" type="password" label="Confirme la constraseña" viewable />
                <flux:checkbox.group wire:model="roles" label="Roles"> {{--respetar los "roles" y variables puestas en User/UserCreate=="roles"--}}
                {{-- "roles" viene de las variables asignadas en User/UserCreate--}}
                 @foreach ($admin as $roles)
                    <flux:checkbox label="{{$roles->name}}" value="{{$roles->name}}"/>
                    @endforeach </flux:checkbox.group>


                <flux:button type="guardar" variant="primary">Guardar</flux:button>

            </form>
        </div>

    </div>
</div>
