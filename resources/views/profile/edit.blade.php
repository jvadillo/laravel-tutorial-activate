<x-layout title="Mi perfil">
    <h1>Mi perfil</h1>

    <form method="POST" action="{{ route('profile.update') }}" novalidate>
        @csrf
        @method('PUT')

        <x-form.input name="name" label="Nombre" :value="$user->name" autocomplete="name" />

        <x-form.input name="email" label="Email" type="email" :value="$user->email" autocomplete="email" />

        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('profile.password.edit') }}">Cambiar la contraseña</a></p>
</x-layout>
