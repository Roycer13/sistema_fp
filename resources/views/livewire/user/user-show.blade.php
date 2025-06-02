<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Mostrar Usuario') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Esta es tu información en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
    </div>

    <div>


        <div class="w-150">
        <p class="mt-2"><strong>Nombre: </strong>{{$user->name}}</p>
        <p class="mt-2"><strong>Email: </strong>{{$user->email}}</p>
<a href="{{ route("users.index")}}" class="mt-2 cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
                Volver</a>
        </div>

    </div>
</div>