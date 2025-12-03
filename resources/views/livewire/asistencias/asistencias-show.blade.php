<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover"
     style="background-image: url('/profesiones/fondotam-blanco.png');">

  <!-- Overlay -->
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70
              via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

  <!-- Tarjeta de título -->
  <div class="relative z-10 mb-8 w-full max-w-4xl mx-auto bg-white/70
              backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">

      <h1 class="text-3xl text-yellow-600 font-extrabold drop-shadow text-center">
        Historial de Asistencias
      </h1>

      <p class="text-lg text-gray-700 font-semibold text-center mt-2">
        {{ $user->name }}
      </p>

      <div class="text-center mt-2 text-sm text-gray-600">
        Viendo: <strong>{{ now()->translatedFormat('F Y') }}</strong>
      </div>

      <flux:separator variant="subtle" class="mt-4" />

      <div class="text-center mt-3">
        <a href="{{ route('asistencias.index') }}"
           class="px-3 py-1 rounded-lg bg-blue-900/80 text-yellow-200
                  hover:bg-blue-900 hover:text-white transition-all shadow
                  text-xs font-semibold border border-blue-100/30">
            Volver
        </a>
      </div>
  </div>

  <!-- Contenedor del calendario -->
  <div class="relative z-10 max-w-4xl mx-auto bg-white/80 backdrop-blur-lg
              rounded-2xl shadow-2xl p-6 border border-gray-200/40">

      <div id="calendario" class="rounded-xl overflow-hidden mb-6"></div>

      <!-- LEYENDA DE COLORES -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-800">
          <div class="flex items-center gap-2">
              <span class="inline-block w-4 h-4 rounded bg-[#15803d] border border-green-900/40"></span>
              <span class="font-semibold">Asistencia completa</span>
              <span class="text-xs text-slate-500">(Ingreso y salida)</span>
          </div>

          <div class="flex items-center gap-2">
              <span class="inline-block w-4 h-4 rounded bg-[#facc15] border border-yellow-500/60"></span>
              <span class="font-semibold">Falta salida</span>
              <span class="text-xs text-slate-500">(Solo ingreso)</span>
          </div>

          <div class="flex items-center gap-2">
              <span class="inline-block w-4 h-4 rounded bg-[#ea580c] border border-orange-600/70"></span>
              <span class="font-semibold">Falta ingreso</span>
              <span class="text-xs text-slate-500">(Solo salida)</span>
          </div>

          <div class="flex items-center gap-2">
              <span class="inline-block w-4 h-4 rounded bg-[#b91c1c] border border-red-900/70"></span>
              <span class="font-semibold">Sin marcaciones</span>
              <span class="text-xs text-slate-500">(Día sin registros)</span>
          </div>
      </div>

  </div>

  <!-- FULLCALENDAR -->
    <!-- FULLCALENDAR -->
  <style>
      /* Estilos para los eventos según estado */

      .fc-event.estado-completo {
          background-color: #15803d !important; /* verde */
          border-color:     #14532d !important;
          color:            #ecfdf5 !important; /* texto verde muy claro */
      }

      .fc-event.estado-falta-salida {
          background-color: #facc15 !important; /* amarillo */
          border-color:     #ca8a04 !important;
          color:            #1f2937 !important; /* gris oscuro para contraste */
      }

      .fc-event.estado-falta-ingreso {
          background-color: #ea580c !important; /* naranja */
          border-color:     #c2410c !important;
          color:            #fefce8 !important;
      }

      .fc-event.estado-sin-marcaciones {
          background-color: #b91c1c !important; /* rojo */
          border-color:     #7f1d1d !important;
          color:            #fee2e2 !important;
      }
  </style>

  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

  <script>
  document.addEventListener("DOMContentLoaded", function() {

      let calendarEl = document.getElementById('calendario');
      if (!calendarEl) return;

      let calendar = new FullCalendar.Calendar(calendarEl, {
          plugins: [ FullCalendar.dayGridPlugin ],
          initialView: 'dayGridMonth',
          locale: 'es',
          height: 650,

          // Cuando cambia el mes, pedimos a Livewire que recargue eventos
          datesSet(info) {
              Livewire.dispatch('actualizarMes', {
                  fecha: info.startStr
              });
          },

          // Opcional: mejorar el render de eventos
          eventDidMount(info) {
              // Tooltip nativo simple
              info.el.title = info.event.title;
              // Bordes redondeados
              info.el.classList.add('rounded-md', 'border', 'border-slate-800/10');
          }
      });

      calendar.render();

      // Recibir eventos desde Livewire
      Livewire.on('actualizar-calendario', (data) => {
          calendar.removeAllEvents();
          calendar.addEventSource(data.eventos);
      });
  });
  </script>

</div>
