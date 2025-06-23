<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Mostrar Producto') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Esta es tu información en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
     @livewireStyles
@livewireScripts

    </div>
<div>
        <td class="px-6 py-2 text-cyan-500 dark:text-gray-300">
    @if(Str::endsWith($documento->carnet, ['jpg','jpeg','png']))
        <img src="{{ asset('storage/'.$documento->carnet) }}" class="h-16 w-auto rounded shadow" alt="Carnet">
    @elseif(Str::endsWith($documento->carnet, 'pdf'))
        <a href="{{ asset('storage/'.$documento->carnet) }}" target="_blank" class="text-blue-500 underline">Ver Documento</a>
    @else
        <span class="text-gray-400">No disponible</span>
            <br>
    @endif
</td>
<td class="px-6 py-2 text-cyan-500 dark:text-gray-300">
    @if(Str::endsWith($documento->croquis, ['jpg','jpeg','png']))
        <img src="{{ asset('storage/'.$documento->croquis) }}" class="h-16 w-auto rounded shadow" alt="Croquis">
    @elseif(Str::endsWith($documento->croquis, 'pdf'))
        <a href="{{ asset('storage/'.$documento->croquis) }}" target="_blank" class="text-blue-500 underline">Ver Documento</a>
    @else
        <span class="text-gray-400">No disponible</span>
            <br>
    @endif
</td><td class="px-6 py-2 text-cyan-500 dark:text-gray-300">
    @if(Str::endsWith($documento->titulo, ['jpg','jpeg','png']))
        <img src="{{ asset('storage/'.$documento->titulo) }}" class="h-16 w-auto rounded shadow" alt="Titulo">
    @elseif(Str::endsWith($documento->titulo, 'pdf'))
        <a href="{{ asset('storage/'.$documento->titulo) }}" target="_blank" class="text-blue-500 underline">Ver Documento</a>
    @else
        <span class="text-gray-400">No disponible</span>
            <br>
    @endif
</td><td class="px-6 py-2 text-cyan-500 dark:text-gray-300">
    @if(Str::endsWith($documento->contrato, ['jpg','jpeg','png']))
        <img src="{{ asset('storage/'.$documento->contrato) }}" class="h-16 w-auto rounded shadow" alt="Contrato">
    @elseif(Str::endsWith($documento->contrato, 'pdf'))
        <a href="{{ asset('storage/'.$documento->contrato) }}" target="_blank" class="text-blue-500 underline">Ver Documento</a>
    @else
        <span class="text-gray-400">No disponible</span>
            <br>
    @endif
</td><td class="px-6 py-2 text-cyan-500 dark:text-gray-300">
    @if(Str::endsWith($documento->libreta, ['jpg','jpeg','png']))
        <img src="{{ asset('storage/'.$documento->libreta) }}" class="h-16 w-auto rounded shadow" alt="Libreta">
    @elseif(Str::endsWith($documento->libreta, 'pdf'))
        <a href="{{ asset('storage/'.$documento->libreta) }}" target="_blank" class="text-blue-500 underline">Ver Documento</a>
    @else
        <span class="text-gray-400">No disponible</span>
            <br>
    @endif
</td><td class="px-6 py-2 text-cyan-500 dark:text-gray-300">
    @if(Str::endsWith($documento->img_funcion, ['jpg','jpeg','png']))
        <img src="{{ asset('storage/'.$documento->img_funcion) }}" class="h-16 w-auto rounded shadow" alt="Funcion">
    @elseif(Str::endsWith($documento->img_funcion, 'pdf'))
        <a href="{{ asset('storage/'.$documento->img_funcion) }}" target="_blank" class="text-blue-500 underline">Ver Documento</a>
    @else
        <span class="text-gray-400">No disponible</span>
            <br>
    @endif
</td><td class="px-6 py-2 text-cyan-500 dark:text-gray-300">
    @if(Str::endsWith($documento->img_memo, ['jpg','jpeg','png']))
        <img src="{{ asset('storage/'.$documento->img_memo) }}" class="h-16 w-auto rounded shadow" alt="img_memo">
    @elseif(Str::endsWith($documento->img_memo, 'pdf'))
        <a href="{{ asset('storage/'.$documento->img_memo) }}" target="_blank" class="text-blue-500 underline">Ver Documento</a>
    @else
        <span class="text-gray-400">No disponible</span>
            <br>
    @endif
</td><td class="px-6 py-2 text-cyan-500 dark:text-gray-300">
    @if(Str::endsWith($documento->img_inicial, ['jpg','jpeg','png']))
        <img src="{{ asset('storage/'.$documento->img_inicial) }}" class="h-16 w-auto rounded shadow" alt="img_inicial">
    @elseif(Str::endsWith($documento->img_inicial, 'pdf'))
        <a href="{{ asset('storage/'.$documento->img_inicial) }}" target="_blank" class="text-blue-500 underline">Ver Documento</a>
    @else
        <span class="text-gray-400">No disponible</span>
            <br>
    @endif
</td>
<td class="px-6 py-2 text-cyan-500 dark:text-gray-300">
    @if(Str::endsWith($documento->img_recurrente, ['jpg','jpeg','png']))
        <img src="{{ asset('storage/'.$documento->img_recurrente) }}" class="h-16 w-auto rounded shadow" alt="img_recurrente">
    @elseif(Str::endsWith($documento->img_recurrente, 'pdf'))
        <a href="{{ asset('storage/'.$documento->img_recurrente) }}" target="_blank" class="text-blue-500 underline">Ver Documento</a>
    @else
        <span class="text-gray-400">No disponible</span>
            <br>
    @endif
</td>
<td class="px-6 py-2 text-cyan-500 dark:text-gray-300">
    @if(Str::endsWith($documento->img_otro, ['jpg','jpeg','png']))
        <img src="{{ asset('storage/'.$documento->img_otro) }}" class="h-16 w-auto rounded shadow" alt="img_otro">
    @elseif(Str::endsWith($documento->img_otro, 'pdf'))
        <a href="{{ asset('storage/'.$documento->img_otro) }}" target="_blank" class="text-blue-500 underline">Ver Documento</a>
    @else
        <span class="text-gray-400">No disponible</span>
            <br>
    @endif
</td>
        <td class="px-6 py-2">
            <br>
            <a href="{{route('documentos.index', $documento->id)}}" class="mr-1 cursor-pointer px-3 py-2 text-xs font-medium text-white bg-gray-500">
            Volver
          </a>

        </td>
</div>


