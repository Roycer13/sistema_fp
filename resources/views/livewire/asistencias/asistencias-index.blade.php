<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Asistencias') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Asistencias del personal') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
    </div>

    <div>
@session('success')
<div class="flex items-center p-2 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 dark:border-green-800" role="alert">
    <svg class="flex-shrink-0 w-5 h-5 mr-2 text-green-700 dark:text-green-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <span class="font-medium">{{ $value }}</span>
</div>
@endsession

@<div class="grid grid-cols-7 gap-2 text-center">
    <div class="font-bold">Lun</div>
    <div class="font-bold">Mar</div>
    <div class="font-bold">Mié</div>
    <div class="font-bold">Jue</div>
    <div class="font-bold">Vie</div>
    <div class="font-bold text-red-500">Sáb</div>
    <div class="font-bold text-red-500">Dom</div>

    @php
        $primerDia = $inicio->copy()->startOfMonth()->dayOfWeekIso;
        for ($i = 1; $i < $primerDia; $i++) echo '<div></div>';
    @endphp

    @foreach ($calendario as $dia)
        <div class="
            p-2 rounded shadow
            @if($dia['estado'] == 'Presente') bg-green-200
            @elseif($dia['estado'] == 'Permiso') bg-yellow-300
            @elseif($dia['estado'] == 'Vacaciones') bg-blue-200
            @elseif($dia['estado'] == 'Baja médica') bg-red-300
            @elseif($dia['estado'] == 'Fin de semana') bg-gray-300
            @else bg-white
            @endif
        ">
            <div class="font-bold">{{ $dia['dia'] }}</div>
            <div class="text-xs">{{ $dia['estado'] }}</div>
        </div>
    @endforeach
</div>

            <button wire:click="delete({{$asistencia->id}})" wire:confirm=" Estas seguro de borrar este producto" class="mr-1 cursor-pointer px-3 py-2 text-xs font-medium text-white bg-red-600">
            Borrar
          </button>
        @endforeach
        </td>
      </tr>
    </tbody>
  </table>
</div>

    </div>
</div>
