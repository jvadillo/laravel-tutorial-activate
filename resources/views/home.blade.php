<x-layout title="Inicio">
    <hgroup>
        <h1>Bienvenido a {{ config('app.name') }}</h1>
        <p>Talleres, charlas, excursiones y deporte: apúntate a las actividades del centro.</p>
    </hgroup>

    <h2>Próximas actividades</h2>

    <div class="cards">
        @foreach ($activities as $activity)
            <x-activity-card :activity="$activity" class="activity-card--featured" />
        @endforeach
    </div>

    <p><a href="{{ route('activities.index') }}" role="button">Ver todas las actividades</a></p>
</x-layout>
