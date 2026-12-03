<x-layout title="Administración">
    <h1>Administración</h1>

    <p>Zona reservada a la administración: todas sus rutas pasan por los middleware <code>auth</code> y <code>admin</code>.</p>

    <div class="cards">
        <article>
            <h3><a href="{{ route('admin.contact-messages.index') }}">Mensajes de contacto</a></h3>
            <p><small>Lee, marca como leídos y borra los mensajes del formulario de contacto.</small></p>
        </article>

        <article>
            <h3><a href="{{ route('admin.categories.index') }}">Categorías</a></h3>
            <p><small>Crea, edita y borra las categorías de las actividades.</small></p>
        </article>
    </div>
</x-layout>
