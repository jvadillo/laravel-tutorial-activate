{{-- Campos compartidos por create y edit. El slug no se escribe: se genera a partir del nombre. --}}
@csrf

<x-form.input name="name" label="Nombre" :value="$category->name" maxlength="50" />

<label for="description">Descripción <small>(opcional)</small></label>
<textarea id="description" name="description" rows="3" maxlength="500"
    @error('description') aria-invalid="true" @enderror>{{ old('description', $category->description) }}</textarea>
@error('description')
    <small class="field-error">{{ $message }}</small>
@enderror
