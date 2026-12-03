<x-layout :title="'Editar: ' . $category->name">
    <p><a href="{{ route('admin.categories.index') }}">← Volver a las categorías</a></p>

    <h1>Editar categoría</h1>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" novalidate>
        @method('PUT')
        @include('admin.categories._form')

        <button type="submit">Guardar cambios</button>
    </form>
</x-layout>
