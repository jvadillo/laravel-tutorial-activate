@props(['activity'])

<article {{ $attributes->merge(['class' => 'activity-card']) }}>
    <h3>
        <a href="{{ route('activities.show', $activity) }}">{{ $activity->title }}</a>
    </h3>

    <p>
        <small>
            {{ $activity->starts_at->translatedFormat('j \d\e F, H:i') }} · {{ $activity->location }}
        </small>
    </p>

    {{ $slot }}
</article>
