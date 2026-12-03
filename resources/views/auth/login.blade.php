<x-layout title="Entrar">
    <h1>Entrar</h1>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <x-form.input name="email" label="Email" type="email" autocomplete="email" />

        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" autocomplete="current-password"
            @error('password') aria-invalid="true" @enderror>
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror

        {{-- ⭐ Recordarme: sigue la sesión aunque se cierre el navegador (cookie remember_web_…) --}}
        <label>
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            Recordarme en este equipo
        </label>

        <button type="submit">Entrar</button>
    </form>

    <p>¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
</x-layout>
