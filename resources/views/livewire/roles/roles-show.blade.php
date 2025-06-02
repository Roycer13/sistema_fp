<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Mostrar Roles y permisos') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Esta es tu información en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
    </div>

    <div>


        <div class="w-150">
        <p class="mt-2"><strong>Nombre: </strong>{{$rol->name}}</p>
        <p class="mt-2"><strong>Permisos: </strong>
        @if ($rol->permissions) {{-- Permission viene de la base de datos, de donde se asigna automaticamente, tener en cuenta al modificar la informacion --}}
                    @foreach ($rol->permissions as $permisos)
                        <flux:badge class="mt-3" color="lime">{{$permisos->name}}</flux:badge>
                    @endforeach
                @endif
        </p>

<a href="{{ route("roles.index")}}" class="mt-6 cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
                Volver</a>
        </div>

    </div>
</div>
