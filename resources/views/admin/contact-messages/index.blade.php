<x-layout title="Mensajes de contacto">
    <p><a href="{{ route('admin.dashboard') }}">← Administración</a></p>

    <h1>Mensajes de contacto</h1>

    <p>
        @if ($unreadCount === 0)
            No tienes mensajes sin leer. 🎉
        @else
            Tienes <strong>{{ $unreadCount }}</strong> {{ $unreadCount === 1 ? 'mensaje' : 'mensajes' }} sin leer.
        @endif
    </p>

    <p>
        @if (request()->boolean('unread'))
            <a href="{{ route('admin.contact-messages.index') }}">Ver todos</a>
        @else
            <a href="{{ route('admin.contact-messages.index', ['unread' => 1]) }}">Solo no leídos</a>
        @endif
    </p>

    @if ($messages->isEmpty())
        <p>No hay mensajes.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>De</th>
                    <th>Asunto</th>
                    <th>Recibido</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($messages as $message)
                    <tr @class(['unread' => ! $message->isRead()])>
                        <td><a href="{{ route('admin.contact-messages.show', $message) }}">{{ $message->name }}</a></td>
                        <td>{{ \App\Models\ContactMessage::SUBJECTS[$message->subject] ?? $message->subject }}</td>
                        <td>{{ $message->created_at->diffForHumans() }}</td>
                        <td>
                            @if ($message->isRead())
                                Leído {{ $message->read_at->diffForHumans() }}
                            @else
                                Sin leer
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $messages->links() }}
    @endif
</x-layout>
