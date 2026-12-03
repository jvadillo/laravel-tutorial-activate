<x-layout :title="$activity->title">
    <p><a href="{{ route('activities.index') }}">← Volver al listado</a></p>

    <p>
        <a href="{{ route('categories.show', $activity->category) }}" class="activity-card__category">
            {{ $activity->category->name }}
        </a>
    </p>

    <h1>{{ $activity->title }}</h1>

    <article>
        <p>{{ $activity->description }}</p>

        <ul>
            <li><strong>Lugar:</strong> {{ $activity->location }}</li>
            <li>
                <strong>Fecha:</strong>
                {{ $activity->starts_at->translatedFormat('l j \d\e F, H:i') }}
            </li>
            <li>
                <strong>Organiza:</strong>
                <a href="{{ route('users.show', $activity->organizer) }}">{{ $activity->organizer->name }}</a>
            </li>
        </ul>
    </article>

    {{-- Solo con sesión (en la sesión 9: solo quien la organiza) --}}
    @auth
    <div class="actions">
        {{-- Editar es un enlace: solo MUESTRA un formulario (GET) --}}
        <a href="{{ route('activities.edit', $activity) }}" role="button" class="secondary">Editar</a>

        {{-- Borrar MODIFICA datos: formulario con @csrf y @method('DELETE'), nunca un enlace --}}
        <form method="POST" action="{{ route('activities.destroy', $activity) }}"
            onsubmit="return confirm('¿Seguro que quieres borrar esta actividad?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="contrast">Borrar</button>
        </form>
    </div>
    @endauth

    <h2>Asistentes</h2>

    <p>👥 Inscritos: {{ $activity->attendees->count() }} / {{ $activity->capacity }}</p>

    <ul>
        @forelse ($activity->attendees as $attendee)
            <li>{{ $attendee->name }}
                <small>(desde {{ $attendee->pivot->created_at->diffForHumans() }})</small></li>
        @empty
            <li>Todavía no hay nadie inscrito.</li>
        @endforelse
    </ul>
</x-layout>
