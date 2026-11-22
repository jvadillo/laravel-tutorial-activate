<x-layout :title="'Categoría: ' . $slug">
    <p><a href="{{ route('activities.index') }}">← Volver a actividades</a></p>

    <h1>Categoría: {{ $slug }}</h1>

    @if (empty($activities))
        <p>No hay resultados para esta búsqueda.</p>
    @else
        <div class="cards">
            @foreach ($activities as $activity)
                <x-activity-card :activity="$activity" />
            @endforeach
        </div>
    @endif
</x-layout>
