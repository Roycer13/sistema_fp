<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">
  <!-- Overlay -->
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 max-w-5xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
    <div class="relative mb-8 w-full text-center">
      <h1 class="text-3xl font-extrabold text-blue-700">Datos Personales</h1>
      <p class="text-lg text-gray-600 mt-1">Información registrada por el usuario</p>
      <hr class="mt-4 border-t-2 border-yellow-200 w-1/2 mx-auto">
    </div>

    <a href="{{ route('datos.index') }}" class="inline-block mb-6 px-6 py-2 rounded-xl bg-yellow-500 text-white font-bold shadow hover:bg-yellow-600 transition-all">
      Volver al listado
    </a>

    <!-- Información mostrada -->
    <div class="grid grid-cols-1 md:grid-cols-2 bg-white border border-gray-200 shadow rounded-xl p-4">
        <span class="font-semibold text-blue-900">Fotografía:</span>
        @if ($datos->foto)
          <img src="{{ asset('storage/' . $datos->foto) }}" class="h-32 w-28 object-cover border rounded shadow">
        @else
          <span class="text-red-500">✖ Información no cargada</span>
        @endif
      </div>
      <br>
    <div class="space-y-6">
      @php
        $campos = [
          'especialidad' => 'Profesión y Especialidad',
          'grado' => 'Cargo Institucional',
          'nombres' => 'Nombres',
          'apellido_pat' => 'Apellido Paterno',
          'apellido_mat' => 'Apellido Materno',
          'fecha_nac' => 'Fecha de Nacimiento',
          'provincia' => 'Provincia de Nacimiento',
          'canton' => 'Cantón',
          'departamento' => 'Departamento',
          'fecha_egres' => 'Fecha de Egreso (militares)',
          'inst_egres' => 'Instituto de Egreso (militares)',
          'carnet_mil' => 'Carnet Militar',
          'carnet' => 'Carnet de Identidad',
          'seguro' => 'N° de Seguro',
          'tipo_sangre' => 'Tipo de Sangre',
          'alergias' => 'Alergias',
          'estado_civil' => 'Estado Civil',
          'apellido_casada' => 'Apellido Casada',
          'domicilio' => 'Domicilio',
          'celular' => 'Celular',
          'email' => 'Email',
          'contacto_emer' => 'Nombre del Contacto de Emergencia',
          'celular_emer' => 'Celular del Contacto'
        ];
      @endphp

      @foreach ($campos as $key => $label)
        <div class="grid grid-cols-1 md:grid-cols-2 bg-white border border-gray-200 shadow rounded-xl p-4">
          <span class="font-semibold text-blue-900">{{ $label }}:</span>
          <span class="text-gray-800">{{ $datos->$key ?? '✖ Información no llenada o cargada' }}</span>
        </div>
      @endforeach

<a href="{{ route('datos.cv.pdf', $datos) }}"
   target="_blank"
   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 shadow">
  <!-- icono impresora -->
  <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/>
  </svg>
  Imprimir Hoja de Vida (PDF)
</a>


    </div>
  </div>
</div>
