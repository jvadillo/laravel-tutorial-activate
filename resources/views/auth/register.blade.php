<x-layout title="Crear cuenta">
    <h1>Crear cuenta</h1>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <x-form.input name="name" label="Nombre" autocomplete="name" />

        <x-form.input name="email" label="Email" type="email" autocomplete="email" />

        {{-- ⚠️ Nunca old('password'): una contraseña no se devuelve al navegador --}}
        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" autocomplete="new-password"
            @error('password') aria-invalid="true" @enderror>
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror

        {{-- El nombre exacto que espera la regla "confirmed" --}}
        <label for="password_confirmation">Repite la contraseña</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">

        <button type="submit">Crear cuenta</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Entra</a></p>
</x-layout>
