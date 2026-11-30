@props(['activity'])

<article {{ $attributes->merge(['class' => 'activity-card']) }}>
    <header>
        <a href="{{ route('categories.show', $activity->category) }}" class="activity-card__category">
            {{ $activity->category->name }}
        </a>
    </header>

    <h3>
        <a href="{{ route('activities.show', $activity) }}">{{ $activity->title }}</a>
    </h3>

    <p>
        <small>
            {{ $activity->starts_at->translatedFormat('j \d\e F, H:i') }} · {{ $activity->location }}
        </small>
    </p>

    <p>
        <small>
            Organiza: <a href="{{ route('users.show', $activity->organizer) }}">{{ $activity->organizer->name }}</a>
            · Plazas libres: {{ $activity->capacity - $activity->attendees_count }}
        </small>
    </p>

    {{ $slot }}
</article>
