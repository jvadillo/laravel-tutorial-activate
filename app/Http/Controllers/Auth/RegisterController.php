<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],   // confirmed → password_confirmation
        ], [], [
            'name' => 'nombre',
            'password' => 'contraseña',
        ]);

        // El cast 'hashed' del modelo User cifra la contraseña al asignarla
        $user = User::create($validated);

        Auth::login($user);                     // 🔑 guarda su id en la sesión
        $request->session()->regenerate();      // 🔒 nuevo id de sesión (evita la fijación de sesión)

        return redirect()->route('activities.index')
            ->with('success', "¡Te damos la bienvenida, {$user->name}!");
    }
}
