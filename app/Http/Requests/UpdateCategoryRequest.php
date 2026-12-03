<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends StoreCategoryRequest
{
    /**
     * Las mismas reglas, pero el nombre es único ignorando la propia categoría
     * (si no, guardar sin cambiar el nombre daría «ya está en uso»).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'name' => ['required', 'string', 'max:50', Rule::unique('categories', 'name')->ignore($this->route('category'))],
        ];
    }
}
