<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover p-6 md:p-8"
     style="background-image: url('/profesiones/fondotam-blanco.png');">

    {{-- Capa de degradado --}}
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 via-gray-800/50 to-gray-500/30 backdrop-blur-sm z-0"></div>

    <div class="relative z-10 w-full max-w-4xl mx-auto space-y-6 md:space-y-8">

        {{-- ENCABEZADO + VOLVER --}}
        <section class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/30 px-6 py-6 md:px-10 md:py-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <flux:heading size="xl" level="1" class="!text-transparent !bg-clip-text !bg-gradient-to-r !from-blue-900 !to-blue-600 !font-black !tracking-tight !uppercase">
                        {{ __('Editar Permisos') }}
                    </flux:heading>
                    <flux:subheading size="lg" class="mt-2 text-gray-700 font-medium">
                        {{ __('Edita los permisos en el formulario') }}
                    </flux:subheading>

                    <div class="mt-4 w-24 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full shadow-md"></div>
                </div>

                <div class="flex justify-start md:justify-end">
                    <a href="{{ route('roles.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 text-xs md:text-sm font-bold shadow-lg hover:from-yellow-500 hover:to-yellow-700 hover:scale-[1.02] transition-all duration-300 border border-yellow-200/60">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Volver
                    </a>
                </div>
            </div>

            <flux:separator variant="subtle" class="mt-4" />
        </section>

        {{-- FORMULARIO --}}
        <section class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl border border-gray-200/60">
            <div class="px-6 py-6 md:px-8 md:py-8">
                <form wire:submit="guardar" class="space-y-6">

                    {{-- Campo Nombre --}}
                    <flux:input
                        wire:model="nombre"
                        type="text"
                        label="Nombre del permiso"
                        placeholder="Añade el nombre de tu permiso"
                    />

                    {{-- Grupo de permisos --}}
                    <div class="bg-blue-50/50 border border-blue-100/80 rounded-2xl p-4 md:p-5">
                        <flux:checkbox.group wire:model="permisos" label="Permisos disponibles">
                            <div class="flex flex-wrap gap-2">
                                @foreach ($admin as $permisos)
                                    <div>
                                        <flux:checkbox
                                            label="{{ $permisos->name }}"
                                            value="{{ $permisos->name }}"
                                        />
                                    </div>

                                    {{-- Separador visual cada 4 permisos --}}
                                    @if ($loop->iteration % 4 === 0 && !$loop->last)
                                        <div class="w-full h-px my-1 border-t border-blue-100"></div>
                                    @endif
                                @endforeach
                            </div>
                        </flux:checkbox.group>
                    </div>


                    {{-- Botones --}}
                    <div class="flex flex-col md:flex-row items-stretch md:items-center justify-end gap-3 pt-2">
                        <a href="{{ route('roles.index') }}"
                           class="inline-flex justify-center items-center px-4 py-2.5 rounded-full border border-gray-300 bg-gray-100 text-gray-700 text-xs md:text-sm font-semibold hover:bg-gray-200 hover:text-gray-900 transition">
                            Cancelar
                        </a>

                        <flux:button
                            type="submit"
                            variant="primary"
                            class="!rounded-full !px-6 !py-2.5 !text-xs md:!text-sm !font-bold">
                            Guardar cambios
                        </flux:button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
