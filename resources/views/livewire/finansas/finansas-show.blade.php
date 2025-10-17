<div class="relative min-h-screen bg-gradient-to-br from-yellow-100 via-white to-blue-100 p-6">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-3xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
        <div class="mb-8 w-full text-center">
            <h1 class="text-3xl font-extrabold text-blue-700 drop-shadow-lg tracking-wide">Información Financiera</h1>
            <p class="text-lg text-gray-700 font-semibold drop-shadow mt-2 mb-6">Visualiza la información registrada</p>
            <hr class="mt-4 border-t-2 border-yellow-200 w-1/2 mx-auto">
        </div>

        <div class="space-y-6 text-center text-gray-800 font-semibold">
            <p><span class="text-blue-800">🏦 Institución Financiera:</span> {{ $finansa->institucion }}</p>
            <p><span class="text-blue-800">💳 Número de Cuenta:</span> {{ $finansa->cuenta }}</p>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('finansas.index') }}" class="inline-block px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm rounded-lg shadow">
                ⬅ Volver
            </a>
        </div>
    </div>
</div>
