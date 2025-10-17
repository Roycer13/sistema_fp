<div class="relative min-h-screen bg-center bg-no-repeat bg-cover p-6" style="background-image: url('/profesiones/fondotam-blanco.png');">
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 max-w-2xl mx-auto bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl border border-gray-200/40 p-8 mt-10">
    <div class="mb-6 text-center">
      <h1 class="text-3xl font-extrabold text-blue-800">Editar Información del Usuario</h1>
      <p class="text-md text-gray-600 mt-2">Modifica los datos y roles del usuario</p>
      <hr class="mt-4 border-t-2 border-yellow-300 w-1/2 mx-auto">
    </div>

    <div class="mb-6 text-right">
      <a href="{{ route('users.index') }}" class="inline-block px-4 py-2 bg-green-500 hover:bg-green-600 text-gray-800 text-sm font-semibold rounded shadow transition">
        ⬅ Volver
      </a>
    </div>

    <form wire:submit="guardar" class="space-y-6 text-gray-700 mb-2">
      <flux:input wire:model="nombre" type="text" label="Nombre" placeholder="Modifica tu nombre"/>
      <flux:input wire:model="email" type="email" label="Email" placeholder="Modifica tu correo" />
      <flux:input wire:model="pass" type="password" label="Contraseña" viewable />
      <flux:input wire:model="confirm" type="password" label="Confirme la contraseña" viewable />

      <div >
        <label class="block text-sm font-bold text-gray-700 mb-2">Roles asignados</label>
        <flux:checkbox.group wire:model="roles">
          @foreach ($admin as $roles)
            <flux:checkbox label="{{ $roles->name }}" value="{{ $roles->name }}" />
          @endforeach
        </flux:checkbox.group>
      </div>

      <div class="pt-4">
        <flux:button type="submit" variant="primary">💾 Guardar</flux:button>
      </div>
    </form>
  </div>
</div>
