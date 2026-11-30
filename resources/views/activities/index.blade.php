<x-layout title="Actividades">
    <h1>Próximas actividades</h1>

    <div class="cards">
        @foreach ($activities as $activity)
            <x-activity-card :activity="$activity" />
        @endforeach
    </div>

    {{ $activities->links() }}
</x-layout>
