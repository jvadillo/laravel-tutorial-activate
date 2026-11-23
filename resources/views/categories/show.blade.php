<x-layout :title="'Categoría: ' . $category->name">
    <p><a href="{{ route('activities.index') }}">← Volver a actividades</a></p>

    <h1>Categoría: {{ $category->name }}</h1>

    @if ($activities->isEmpty())
        <p>No hay resultados para esta categoría.</p>
    @else
        <div class="cards">
            @foreach ($activities as $activity)
                <x-activity-card :activity="$activity" />
            @endforeach
        </div>
    @endif
</x-layout>
