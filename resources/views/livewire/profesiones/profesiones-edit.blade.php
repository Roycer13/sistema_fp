<div class="relative min-h-screen bg-gradient-to-br from-yellow-100 via-white to-blue-100 p-6">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-3xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
        <div class="mb-8 w-full text-center">
        <h1 class="text-3xl font-extrabold text-blue-800 drop-shadow">Editar Información Académica y Laboral</h1>
        <p class="text-lg text-gray-700 mt-2 font-medium">Actualiza tus títulos, cargos y experiencias en el siguiente formulario</p>
        <hr class="mt-4 border-t-2 border-yellow-300 w-1/2 mx-auto">
    </div>

    <div class="max-w-5xl mx-auto bg-white/80 backdrop-blur-lg rounded-2xl shadow-xl p-8 border border-gray-200/60">
        <div class="flex justify-end mb-6">
            <a href="{{ route('profesiones.index') }}" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold shadow">
                ⬅ Volver
            </a>
        </div>

        <form wire:submit.prevent="guardar" class="space-y-10">

            {{-- INFORMACIÓN ACADÉMICA PRINCIPAL --}}
            <div class="border border-yellow-300 bg-yellow-50/40 p-6 rounded-xl shadow-inner">
                <h2 class="text-xl font-bold text-blue-900 mb-4">Datos Académicos Principales</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    <flux:input wire:model="profesion" type="text" label="Profesión" placeholder="Ej: Médico Cirujano" />
                    <flux:input wire:model="cargo" type="text" label="Cargo" placeholder="Ej: Coordinador General" />
                    <flux:input wire:model="grado_aca" type="text" label="Grado Académico" placeholder="Ej: Maestría / Doctorado" />
                    <flux:input wire:model="descripcion" type="text" label="Descripción" placeholder="Resumen del título obtenido" />
                    <flux:input wire:model="gestion" type="date" label="Fecha de realización" />
                    <flux:input wire:model="instituto" type="text" label="Instituto" placeholder="Nombre del instituto" />
                    <flux:input wire:model="ciudad_pais" type="text" label="Ciudad / País" placeholder="Ej: Sucre, Bolivia" />
                    <flux:input wire:model="folio_g" type="text" label="Número de Folio" placeholder="Folio del documento" />
                </div>
            </div>

            {{-- OTROS TÍTULOS ACADÉMICOS --}}
            @for ($i = 1; $i <= 2; $i++)
                <div class="border border-blue-300 bg-blue-50/40 p-6 rounded-xl shadow-inner">
                    <h2 class="text-xl font-bold text-blue-900 mb-4">Otro Título Académico {{ $i }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        <flux:input wire:model="titulo{{ $i }}" type="text" label="Título" placeholder="Ej: Diplomado en Normativa Militar" />
                        <flux:input wire:model="descripcion{{ $i }}" type="text" label="Descripción" placeholder="Breve descripción" />
                        <flux:input wire:model="gestion{{ $i }}" type="date" label="Fecha de realización" />
                        <flux:input wire:model="instituto{{ $i }}" type="text" label="Instituto" placeholder="Nombre del instituto" />
                        <flux:input wire:model="ciudad_pais{{ $i }}" type="text" label="Ciudad / País" placeholder="Lugar donde se realizó" />
                        <flux:input wire:model="folio_g{{ $i }}" type="text" label="Número de Folio" placeholder="Folio correspondiente" />
                    </div>
                </div>
            @endfor

            {{-- EXPERIENCIA LABORAL --}}
            <div class="border border-gray-300 bg-gray-50/60 p-6 rounded-xl shadow-inner">
                <h2 class="text-xl font-bold text-blue-900 mb-4">Experiencia Laboral</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    <flux:input wire:model="xp_desde" type="date" label="Desde" />
                    <flux:input wire:model="xp_hasta" type="date" label="Hasta" />
                    <flux:input wire:model="xp_cargo" type="text" label="Cargo anterior" placeholder="Ej: Supervisor Técnico" />
                    <flux:input wire:model="xp_nom_empre" type="text" label="Empresa" placeholder="Nombre de la institución / empresa" />
                    <flux:input wire:model="motivo" type="text" label="Motivo de salida" placeholder="Ej: Finalización de contrato" />
                    <flux:input wire:model="xp_folio" type="text" label="Número de Folio" placeholder="Folio del respaldo" />
                </div>
            </div>

            <div class="flex justify-center mt-10">
                <flux:button type="submit" variant="primary">Actualizar Información</flux:button>
            </div>
        </form>
    </div>
</div>
