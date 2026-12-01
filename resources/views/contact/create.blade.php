<x-layout title="Contacto">
    <h1>Contacto</h1>
    <p>¿Tienes una duda, una propuesta de actividad o quieres avisarnos de una incidencia? Escríbenos.</p>

    <form method="POST" action="{{ route('contact.store') }}" novalidate>
        @csrf

        <x-form.input name="name" label="Nombre" maxlength="100" />

        <x-form.input name="email" label="Correo electrónico" type="email" />

        <label for="subject">Asunto</label>
        <select id="subject" name="subject" @error('subject') aria-invalid="true" @enderror>
            <option value="">Elige un asunto…</option>
            @foreach ($subjects as $value => $label)
                <option value="{{ $value }}" @selected(old('subject') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('subject')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label for="message">Mensaje</label>
        <textarea id="message" name="message" rows="6"
            @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
        @error('message')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <label>
            <input type="checkbox" name="privacy" value="1" @checked(old('privacy'))
                @error('privacy') aria-invalid="true" @enderror>
            He leído y acepto la política de privacidad
        </label>
        @error('privacy')
            <small class="field-error">{{ $message }}</small>
        @enderror

        <button>Enviar</button>
    </form>
</x-layout>
