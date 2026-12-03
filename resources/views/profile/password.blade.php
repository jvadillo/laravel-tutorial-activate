<x-layout title="Cambiar la contraseña">
    <p><a href="{{ route('profile.edit') }}">← Volver a mi perfil</a></p>

    <h1>Cambiar la contraseña</h1>

    {{-- Todos los campos son type="password" y ninguno usa old() --}}
    <form method="POST" action="{{ route('profile.password.update') }}" novalidate>
        @csrf
        @method('PUT')

        <label for="current_password">Contraseña actual</label>
        <input id="current_password" name="current_password" type="password" autocomplete="current-password"
            @error('current_password') aria-invalid="true" @enderror>
        @error('current_password')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label for="password">Nueva contraseña</label>
        <input id="password" name="password" type="password" autocomplete="new-password"
            @error('password') aria-invalid="true" @enderror>
        @error('password')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label for="password_confirmation">Repite la nueva contraseña</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">

        <button type="submit">Cambiar la contraseña</button>
    </form>
</x-layout>
