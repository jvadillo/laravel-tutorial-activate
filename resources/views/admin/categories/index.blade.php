<x-layout title="Categorías">
    <p><a href="{{ route('admin.dashboard') }}">← Administración</a></p>

    <h1>Categorías</h1>

    <p><a href="{{ route('admin.categories.create') }}" role="button">Nueva categoría</a></p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Slug</th>
                <th>Actividades</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a></td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td>{{ $category->activities_count }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.categories.edit', $category) }}">Editar</a>

                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                            onsubmit="return confirm('¿Seguro que quieres borrar «{{ $category->name }}»?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="contrast outline">Borrar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>
