<div class="relative min-h-screen bg-gradient-to-br from-yellow-100 via-white to-blue-100 p-6">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-3xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
        <div class="mb-8 w-full text-center">
        <h1 class="text-3xl font-extrabold text-blue-800 drop-shadow">Información Académica y Laboral</h1>
        <p class="text-lg text-gray-700 mt-2 font-medium">Vista de los datos registrados</p>
        <hr class="mt-4 border-t-2 border-yellow-300 w-1/2 mx-auto">
    </div>

    <div class="max-w-5xl mx-auto bg-white/80 backdrop-blur-md rounded-2xl shadow-xl p-8 border border-gray-200/60">
        <div class="flex justify-end mb-6">
            <a href="{{ route('profesiones.index') }}" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold shadow">
                ⬅ Volver
            </a>
        </div>

        @php
            function mostrarDato($valor) {
                return $valor ? $valor : '❌ Información no llenada o cargada';
            }
        @endphp

        {{-- INFORMACIÓN ACADÉMICA PRINCIPAL --}}
        <div class="border border-yellow-300 bg-yellow-50/40 p-6 rounded-xl shadow-inner">
            <h2 class="text-xl font-bold text-blue-900 mb-4">Datos Académicos Principales</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-sm text-gray-800">
                <div><strong>Profesión:</strong> {{ mostrarDato($profesion->profesion ?? null) }}</div>
                <div><strong>Cargo:</strong> {{ mostrarDato($profesion->cargo ?? null) }}</div>
                <div><strong>Grado Académico:</strong> {{ mostrarDato($profesion->grado_aca ?? null) }}</div>
                <div><strong>Descripción:</strong> {{ mostrarDato($profesion->descripcion ?? null) }}</div>
                <div><strong>Fecha Realizada:</strong> {{ mostrarDato($profesion->gestion ?? null) }}</div>
                <div><strong>Instituto:</strong> {{ mostrarDato($profesion->instituto ?? null) }}</div>
                <div><strong>Ciudad / País:</strong> {{ mostrarDato($profesion->ciudad_pais ?? null) }}</div>
                <div><strong>Folio:</strong> {{ mostrarDato($profesion->folio_g ?? null) }}</div>
            </div>
        </div>

        {{-- OTROS TÍTULOS ACADÉMICOS --}}
        @for ($i = 1; $i <= 2; $i++)
            <div class="border border-blue-300 bg-blue-50/40 p-6 rounded-xl shadow-inner">
                <h2 class="text-xl font-bold text-blue-900 mb-4">Otro Título Académico {{ $i }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-sm text-gray-800">
                    <div><strong>Título:</strong> {{ mostrarDato($profesion->{'titulo'.$i} ?? null) }}</div>
                    <div><strong>Descripción:</strong> {{ mostrarDato($profesion->{'descripcion'.$i} ?? null) }}</div>
                    <div><strong>Fecha Realizada:</strong> {{ mostrarDato($profesion->{'gestion'.$i} ?? null) }}</div>
                    <div><strong>Instituto:</strong> {{ mostrarDato($profesion->{'instituto'.$i} ?? null) }}</div>
                    <div><strong>Ciudad / País:</strong> {{ mostrarDato($profesion->{'ciudad_pais'.$i} ?? null) }}</div>
                    <div><strong>Folio:</strong> {{ mostrarDato($profesion->{'folio_g'.$i} ?? null) }}</div>
                </div>
            </div>
        @endfor

        {{-- EXPERIENCIA LABORAL --}}
        <div class="border border-gray-300 bg-gray-50/60 p-6 rounded-xl shadow-inner">
            <h2 class="text-xl font-bold text-blue-900 mb-4">Experiencia Laboral</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-sm text-gray-800">
                <div><strong>Desde:</strong> {{ mostrarDato($profesion->xp_desde ?? null) }}</div>
                <div><strong>Hasta:</strong> {{ mostrarDato($profesion->xp_hasta ?? null) }}</div>
                <div><strong>Cargo:</strong> {{ mostrarDato($profesion->xp_cargo ?? null) }}</div>
                <div><strong>Empresa:</strong> {{ mostrarDato($profesion->xp_nom_empre ?? null) }}</div>
                <div><strong>Motivo de salida:</strong> {{ mostrarDato($profesion->motivo ?? null) }}</div>
                <div><strong>Folio:</strong> {{ mostrarDato($profesion->xp_folio ?? null) }}</div>
            </div>
        </div>
    </div>
</div>

