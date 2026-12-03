<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Hacer login es CREAR una sesión (store) y hacer logout es DESTRUIRLA (destroy).
 */
class SessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        // Solo comprobamos que lleguen los datos: nada de unique ni min:8 (eso era para crear la cuenta)
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [], [
            'password' => 'contraseña',
        ]);

        // ⭐ Recordarme: el 2.º parámetro de attempt(), NUNCA dentro de $credentials
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();     // 🔒 siempre que alguien inicia sesión, se regenera

            // intended(): a donde iba antes de que el middleware auth le mandara al login
            return redirect()->intended(route('activities.index'))
                ->with('success', 'Has iniciado sesión.');
        }

        // Un único mensaje, sin decir qué falla: evita la enumeración de usuarios
        return back()
            ->withErrors(['email' => 'El email o la contraseña no son correctos.'])
            ->onlyInput('email');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();                             // olvida al usuario
        $request->session()->invalidate();          // vacía la sesión
        $request->session()->regenerateToken();     // nuevo token CSRF

        return redirect()->route('home');
    }
}
