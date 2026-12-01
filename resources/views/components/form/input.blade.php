@props(['name', 'label', 'type' => 'text'])

<label for="{{ $name }}">{{ $label }}</label>
<input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}"
    @error($name) aria-invalid="true" @enderror
    {{ $attributes }}>
@error($name)
    <small class="field-error">{{ $message }}</small>
@enderror
