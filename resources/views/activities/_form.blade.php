{{--
    Campos compartidos por create.blade.php y edit.blade.php.
    old('campo', $activity->campo): si falló la validación, lo que se escribió; si no, el valor de la actividad
    (en "crear" la actividad es new Activity(), así que sus campos valen null).
--}}
@csrf

<label for="title">Título</label>
<input id="title" name="title" value="{{ old('title', $activity->title) }}"
    @error('title') aria-invalid="true" @enderror>
@error('title')
    <small class="field-error">{{ $message }}</small>
@enderror

<label for="description">Descripción</label>
<textarea id="description" name="description" rows="4"
    @error('description') aria-invalid="true" @enderror>{{ old('description', $activity->description) }}</textarea>
@error('description')
    <small class="field-error">{{ $message }}</small>
@enderror

<label for="location">Lugar</label>
<input id="location" name="location" value="{{ old('location', $activity->location) }}"
    @error('location') aria-invalid="true" @enderror>
@error('location')
    <small class="field-error">{{ $message }}</small>
@enderror

<div class="grid">
    <div>
        <label for="starts_at">Fecha</label>
        {{-- datetime-local exige "2026-12-02T16:00"; ?-> evita el error cuando starts_at es null (actividad nueva) --}}
        <input type="datetime-local" id="starts_at" name="starts_at"
            value="{{ old('starts_at', $activity->starts_at?->format('Y-m-d\TH:i')) }}"
            @error('starts_at') aria-invalid="true" @enderror>
        @error('starts_at')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div>
        <label for="capacity">Plazas</label>
        <input type="number" id="capacity" name="capacity" min="1" max="500"
            value="{{ old('capacity', $activity->capacity) }}"
            @error('capacity') aria-invalid="true" @enderror>
        @error('capacity')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>
</div>

<label for="category_id">Categoría</label>
<select id="category_id" name="category_id"
    @error('category_id') aria-invalid="true" @enderror>
    <option value="">Elige una categoría…</option>
    @foreach ($categories as $category)
        {{-- == y no ===: old() devuelve "3" y el id es 3 --}}
        <option value="{{ $category->id }}" @selected(old('category_id', $activity->category_id) == $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>
@error('category_id')
    <small class="field-error">{{ $message }}</small>
@enderror
