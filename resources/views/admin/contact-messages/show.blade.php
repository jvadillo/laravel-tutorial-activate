<x-layout :title="'Mensaje de ' . $message->name">
    <p><a href="{{ route('admin.contact-messages.index') }}">← Volver a los mensajes</a></p>

    <h1>Mensaje de {{ $message->name }}</h1>

    <article>
        <ul>
            <li><strong>Correo:</strong> <a href="mailto:{{ $message->email }}">{{ $message->email }}</a></li>
            <li><strong>Asunto:</strong> {{ \App\Models\ContactMessage::SUBJECTS[$message->subject] ?? $message->subject }}</li>
            <li><strong>Recibido:</strong> {{ $message->created_at->translatedFormat('j \d\e F \d\e Y, H:i') }}</li>
            <li>
                <strong>Estado:</strong>
                @if ($message->isRead())
                    Leído {{ $message->read_at->diffForHumans() }}
                @else
                    Sin leer
                @endif
            </li>
        </ul>

        {{-- white-space: pre-line respeta los saltos de línea sin tener que imprimir HTML sin escapar --}}
        <p style="white-space: pre-line">{{ $message->message }}</p>
    </article>

    <div class="actions">
        {{-- PATCH: solo cambiamos un campo (read_at) --}}
        <form method="POST" action="{{ route('admin.contact-messages.update', $message) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="secondary">
                {{ $message->isRead() ? 'Marcar como no leído' : 'Marcar como leído' }}
            </button>
        </form>

        <form method="POST" action="{{ route('admin.contact-messages.destroy', $message) }}"
            onsubmit="return confirm('¿Seguro que quieres borrar este mensaje?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="contrast">Borrar</button>
        </form>
    </div>
</x-layout>
