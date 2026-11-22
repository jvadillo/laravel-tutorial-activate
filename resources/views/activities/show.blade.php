<x-layout :title="$activity['title']">
    <p><a href="{{ route('activities.index') }}">← Volver al listado</a></p>

    <h1>{{ $activity['title'] }}</h1>

    <article>
        <ul>
            <li>
                <strong>Categoría:</strong>
                <a href="{{ route('categories.show', ['slug' => $activity['category']]) }}">
                    {{ $activity['category'] }}
                </a>
            </li>
            <li><strong>Lugar:</strong> {{ $activity['location'] }}</li>
            <li><strong>Fecha:</strong> {{ $activity['starts_at'] }}</li>
            <li><strong>Plazas:</strong> {{ $activity['capacity'] }}</li>
        </ul>
    </article>
</x-layout>
