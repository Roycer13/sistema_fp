<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;
use Illuminate\Container\Attributes\Auth;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            /** @var \Illuminate\Contracts\Auth\MustVerifyEmail $user */
            $user = $request->user();

            event(new Verified($user));
        }

        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Intenta autenticar al usuario como siempre.
        $request->authenticate();

        // 2. Obtenemos el usuario que acaba de iniciar sesión.
        $user = Auth::user();

        // --- LÓGICA DE VERIFICACIÓN AÑADIDA ---
        // 3. Verificamos si la cuenta es temporal y si ya ha expirado.
        if ($user->temporal && $user->fecha_expiracion && Carbon::now('America/La_Paz')->isAfter($user->fecha_expiracion)) {

            // Si la cuenta ha expirado, cerramos su sesión inmediatamente.
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Y lo devolvemos a la página de login con un mensaje de error específico.
            return back()->withErrors([
                'email' => 'Esta cuenta temporal ha expirado. Por favor, contacte a un administrador.',
            ]);
        }
        // --- FIN DE LA LÓGICA AÑADIDA ---

        // 4. Si la cuenta no ha expirado (o no es temporal), continuamos con el proceso normal.
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
