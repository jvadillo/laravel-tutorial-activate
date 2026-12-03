<x-layout title="Nueva categoría">
    <p><a href="{{ route('admin.categories.index') }}">← Volver a las categorías</a></p>

    <h1>Nueva categoría</h1>

    <form method="POST" action="{{ route('admin.categories.store') }}" novalidate>
        @include('admin.categories._form')

        <button type="submit">Crear categoría</button>
    </form>
</x-layout>
