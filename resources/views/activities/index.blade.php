<x-layout title="Actividades">
    <h1>Próximas actividades</h1>

    <div class="cards">
        @foreach ($activities as $activity)
            <x-activity-card :activity="$activity">
                {{-- ⭐ Enlace Editar en cada tarjeta (va al $slot del componente) --}}
                @can('update', $activity)
                    <footer><a href="{{ route('activities.edit', $activity) }}">Editar</a></footer>
                @endcan
            </x-activity-card>
        @endforeach
    </div>

    {{ $activities->links() }}
</x-layout>
