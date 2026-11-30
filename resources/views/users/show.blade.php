<x-layout :title="$user->name">
    <p><a href="{{ route('activities.index') }}">← Volver a actividades</a></p>

    <hgroup>
        <h1>{{ $user->name }}</h1>
        <p>Miembro desde {{ $user->created_at->diffForHumans() }}</p>
    </hgroup>

    <p>Se ha apuntado a {{ $joinedActivitiesCount }} actividades.</p>

    <h2>Actividades que organiza</h2>

    @if ($activities->isEmpty())
        <p>No organiza ninguna actividad próxima.</p>
    @else
        <div class="cards">
            @foreach ($activities as $activity)
                <x-activity-card :activity="$activity" />
            @endforeach
        </div>
    @endif
</x-layout>
