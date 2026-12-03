<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Reto de la sesión 8: «Mi perfil». Todas las rutas tienen el middleware auth,
 * así que $request->user() nunca es null.
 */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'lowercase', 'email', 'max:255',
                // Único… salvo con respecto al propio usuario (si no, guardar sin cambios daría error)
                Rule::unique('users')->ignore($request->user()),
            ],
        ], [], [
            'name' => 'nombre',
        ]);

        $request->user()->update($validated);

        return back()->with('success', 'Perfil actualizado.');
    }

    /**
     * ⭐ Extra 2: cambiar la contraseña, en una página aparte.
     */
    public function editPassword(): View
    {
        return view('profile.password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],   // coincide con la contraseña actual
            'password' => ['required', 'confirmed', 'min:8'],
        ], [], [
            'current_password' => 'contraseña actual',
            'password' => 'nueva contraseña',
        ]);

        $request->user()->update(['password' => $validated['password']]);   // el cast hashed la cifra

        return redirect()->route('profile.edit')
            ->with('success', 'Contraseña cambiada.');
    }
}
