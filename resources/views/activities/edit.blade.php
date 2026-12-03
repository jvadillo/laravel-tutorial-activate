<x-layout :title="'Editar: ' . $activity->title">
    <p><a href="{{ route('activities.show', $activity) }}">← Volver a la actividad</a></p>

    <h1>Editar actividad</h1>

    <form method="POST" action="{{ route('activities.update', $activity) }}" novalidate>
        {{-- Un formulario HTML solo envía GET o POST: @method('PUT') "disfraza" el POST --}}
        @method('PUT')
        @include('activities._form')

        <button type="submit">Guardar cambios</button>
    </form>
</x-layout>
