<div class="relative min-h-screen bg-gradient-to-br from-yellow-100 via-white to-blue-100 p-6">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-3xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
        <div class="mb-8 w-full text-center">
        <h1 class="text-3xl font-extrabold text-blue-800 drop-shadow">Información Familiar</h1>
        <p class="text-lg text-gray-700 mt-2 font-medium">Estos son los datos registrados</p>
        <hr class="mt-4 border-t-2 border-blue-300 w-1/2 mx-auto">
    </div>

    <div class="max-w-3xl mx-auto bg-white/80 backdrop-blur rounded-2xl shadow-xl p-8 border border-gray-200/60">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-gray-800 text-sm font-medium">
            <p><strong>Pareja:</strong> {{ $familiares->nom_par }}</p>
            <p><strong>Dirección Pareja:</strong> {{ $familiares->dir_par }}</p>
            <p><strong>Hijo 1:</strong> {{ $familiares->nom_hij }}</p>
            <p><strong>Hijo 2:</strong> {{ $familiares->nom_hij1 }}</p>
            <p><strong>Hijo 3:</strong> {{ $familiares->nom_hij2 }}</p>
            <p><strong>Padre:</strong> {{ $familiares->nom_pad }}</p>
            <p><strong>Madre:</strong> {{ $familiares->nom_mad }}</p>
            <p><strong>Dirección Familiares:</strong> {{ $familiares->dir_pad }}</p>
        </div>

        <div class="flex justify-center mt-10">
            <a href="{{ route('familiares.index') }}" class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-semibold shadow">
                ⬅ Volver
            </a>
        </div>
    </div>
</div>
