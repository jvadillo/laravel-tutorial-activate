@props(['activity'])

<article {{ $attributes->merge(['class' => 'activity-card']) }}>
    <header>
        <a href="{{ route('categories.show', ['slug' => $activity['category']]) }}" class="activity-card__category">
            {{ $activity['category'] }}
        </a>
    </header>

    <h3>
        <a href="{{ route('activities.show', $activity['id']) }}">{{ $activity['title'] }}</a>
    </h3>

    <p>
        <small>{{ $activity['starts_at'] }} · {{ $activity['location'] }}</small>
    </p>

    {{ $slot }}
</article>
