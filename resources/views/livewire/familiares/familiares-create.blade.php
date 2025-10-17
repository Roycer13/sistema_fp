<div class="relative min-h-screen bg-gradient-to-br from-yellow-100 via-white to-blue-100 p-6">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-3xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
        <div class="mb-8 w-full text-center">
            <h1 class="text-3xl font-extrabold text-blue-800 drop-shadow">Registro de Información Familiar</h1>
            <p class="text-lg text-gray-700 mt-2 font-medium">Completa los datos de tus familiares en el siguiente formulario</p>
            <hr class="mt-4 border-t-2 border-yellow-300 w-1/2 mx-auto">
        </div>

        <div class="max-w-4xl mx-auto bg-white/80 backdrop-blur-lg rounded-2xl shadow-xl p-8 border border-gray-200/60">
            <div class="flex justify-end mb-6">
                <a href="{{ route('familiares.index') }}" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold shadow">
                    ⬅ Volver
                </a>
            </div>

            <form wire:submit.prevent="guardar" class="space-y-6">
                <h2 class="text-lg font-semibold text-blue-700 mt-6">Información de la pareja (si corresponde)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <flux:input wire:model="nom_par" type="text" label="Nombre de la pareja" placeholder="Ej: Ana Pérez" />
                    <flux:input wire:model="dir_par" type="text" label="Dirección de la pareja" placeholder="Ej: Av. Sucre #456" />
                </div>

                <h2 class="text-lg font-semibold text-blue-700 mt-6">Información de Hijos (si corresponde)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <flux:input wire:model="hijos.0.nombre" type="text" label="Hijo 1" placeholder="Nombre del hijo" />
                    <flux:input wire:model="hijos.0.fecha_nacimiento" type="date" label="Fecha de nacimiento" />
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <flux:input wire:model="hijos.1.nombre" type="text" label="Hijo 2" placeholder="Nombre del hijo" />
                    <flux:input wire:model="hijos.1.fecha_nacimiento" type="date" label="Fecha de nacimiento" />
                </div>
                <h2 class="text-lg font-semibold text-blue-700 mt-6">Información de Padres</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <flux:input wire:model="nom_pad" type="text" label="Nombre del padre" placeholder="Ej: Juan Pérez" />
                    <flux:input wire:model="nom_mad" type="text" label="Nombre de la madre" placeholder="Ej: Rosa Méndez" />
                </div>

                <flux:input wire:model="dir_pad" type="text" label="Dirección de los padres o familiares cercanos" placeholder="Ej: Barrio Central, Calle 10" />

                <div class="flex justify-center mt-8">
                    <flux:button type="submit" variant="primary">Guardar Información Familiar</flux:button>
                </div>
            </form>
        </div>
    </div>
</div>
