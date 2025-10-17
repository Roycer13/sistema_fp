<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    public function login(): void
    {
        $this->validate();
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email) . '|' . request()->ip());
    }
}; ?>

<div class="flex flex-col gap-8 max-w-md w-full mx-auto bg-white rounded-2xl shadow-xl p-8">
    <div class="flex flex-col items-center gap-2">
        <img src="/Logo_TAMep.ico" alt="Logo TAMep" class="w-16 mb-2">
        <h2 class="text-2xl font-bold text-yellow-600">Accede a tu cuenta</h2>
        <p class="text-gray-500 text-sm text-center">Ingresa tus credenciales institucionales para continuar.</p>
    </div>

    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit.prevent="login" class="flex flex-col gap-6">
        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Correo electrónico</label>
            <input
                id="email"
                type="email"
                wire:model.defer="email"
                required
                autofocus
                autocomplete="email"
                placeholder="usuario@ejemplo.com"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500 text-gray-800 placeholder-gray-400" />
            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
            <input
                id="password"
                type="password"
                wire:model.defer="password"
                required
                autocomplete="current-password"
                placeholder="Contraseña"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500 text-gray-800 placeholder-gray-400" />
            @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="block text-sm text-yellow-600 hover:underline mt-2 text-right">
                ¿Olvidaste tu contraseña?
            </a>
            @endif
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember" type="checkbox" wire:model="remember" class="rounded border-gray-300 text-yellow-600 shadow-sm focus:ring-yellow-500">
            <label for="remember" class="ml-2 block text-sm text-gray-700">Recuérdame</label>
        </div>

        <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-400 text-white font-bold rounded-lg py-3 transition-all">
            Iniciar sesión
        </button>
    </form>
</div>