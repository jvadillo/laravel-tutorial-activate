<x-layout :title="'Categoría: ' . $category->name">
    <p><a href="{{ route('activities.index') }}">← Volver a actividades</a></p>

    <h1>Categoría: {{ $category->name }}</h1>

    <p>Actividades próximas: {{ $activities->count() }}</p>

    @if ($activities->isEmpty())
        <p>Todavía no hay actividades próximas en esta categoría.</p>
    @else
        <div class="cards">
            @foreach ($activities as $activity)
                <x-activity-card :activity="$activity" />
            @endforeach
        </div>
    @endif
</x-layout>
