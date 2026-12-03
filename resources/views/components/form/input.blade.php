@props(['name', 'label', 'type' => 'text', 'value' => null])

{{-- value: valor inicial (p. ej. el del usuario al editar). old() tiene prioridad si falló la validación --}}
<label for="{{ $name }}">{{ $label }}</label>
<input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}"
    @error($name) aria-invalid="true" @enderror
    {{ $attributes }}>
@error($name)
    <small class="field-error">{{ $message }}</small>
@enderror
