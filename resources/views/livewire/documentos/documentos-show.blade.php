<div class="min-h-screen bg-gradient-to-br from-yellow-100 via-white to-blue-100 p-6">
  <div class="relative mb-8 w-full text-center">
    <h1 class="text-3xl font-extrabold text-blue-700">Mostrar Documentos del Usuario</h1>
    <p class="text-lg text-gray-600 mt-1">Visualización de los documentos almacenados</p>
    <hr class="mt-4 border-t-2 border-yellow-200 w-1/2 mx-auto">
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @php
        $documentos = [
            ['label' => 'Carnet', 'archivo' => $documento->carnet],
            ['label' => 'Croquis', 'archivo' => $documento->croquis],
            ['label' => 'Título', 'archivo' => $documento->titulo],
            ['label' => 'Contrato', 'archivo' => $documento->contrato],
            ['label' => 'Libreta', 'archivo' => $documento->libreta],
            ['label' => 'Función', 'archivo' => $documento->img_funcion],
            ['label' => 'Memo', 'archivo' => $documento->img_memo],
            ['label' => 'Inicial', 'archivo' => $documento->img_inicial],
            ['label' => 'Recurrente', 'archivo' => $documento->img_recurrente],
            ['label' => 'Otro', 'archivo' => $documento->img_otro],
        ];
    @endphp

    @foreach ($documentos as $doc)
    <div class="bg-white/80 backdrop-blur rounded-xl shadow-lg border border-gray-300 p-4 text-center">
        @if(Str::endsWith($doc['archivo'], ['jpg','jpeg','png']))
            <img src="{{ asset('storage/' . $doc['archivo']) }}" alt="{{ $doc['label'] }}" class="mx-auto h-32 object-contain rounded shadow mb-2">
        @elseif(Str::endsWith($doc['archivo'], 'pdf'))
            <iframe src="{{ asset('storage/' . $doc['archivo']) }}" class="w-full h-32 rounded shadow border" frameborder="0"></iframe>
        @else
            <span class="text-gray-400 block h-32 flex items-center justify-center border rounded bg-gray-50 mb-2">Archivo no disponible</span>
        @endif
        <div class="text-sm font-semibold text-blue-800 mt-2">{{ $doc['label'] }}</div>
        @if(Str::endsWith($doc['archivo'], ['pdf', 'jpg', 'jpeg', 'png']))
            <a href="{{ asset('storage/' . $doc['archivo']) }}" target="_blank" class="text-xs mt-1 inline-block text-blue-600 font-bold underline">Ver a detalle</a>
        @endif
    </div>
    @endforeach
  </div>

  <div class="mt-8 text-center">
    <a href="{{ route('documentos.index', $documento->id) }}" class="inline-block mt-6 px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm rounded-lg shadow">
      ⬅ Volver
    </a>
  </div>
</div>
