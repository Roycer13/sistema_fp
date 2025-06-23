<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Llenar informacion academica') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Añade la informacion academica y otros cursos en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
    </div>
<div>
<div class="max-w-xl mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Registrar Nueva Huella</h1>
        <a href="{{ route('huellas.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">← Volver al listado</a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
       <form wire:submit.prevent="startScan">
        <label for="user_id">Seleccionar Usuario:</label>
        <select wire:model="user_id" class="border p-2 mb-3">
            <option value="">-- Seleccione --</option>
        @if (!empty($users) && count($users) > 0)
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }} (ID: {{ $user->id }})</option>
            @endforeach
            @else
            <option disabled>No hay usuarios disponibles</option>
        @endif
        </select>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded" @if($scanning) disabled @endif>
            Iniciar Registro de Huella
        </button>
    </form>

    @if ($message)
        <p class="mt-4 text-lg">{{ $message }}</p>
    @endif

    @if ($scanning)
        <p class="text-yellow-600 mt-2">🕒 Esperando huella... tienes 2 minutos.</p>
        <script>
            setTimeout(() => {
                location.reload();
            }, 2 * 60 * 1000); // 2 minutos
        </script>
    @endif
    </div>
</div>
