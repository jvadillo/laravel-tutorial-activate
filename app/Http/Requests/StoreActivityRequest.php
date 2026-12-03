<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
{
    /**
     * ¿Puede este usuario hacer esta petición? De momento, todo el mundo (sesión 9).
     *
     * ⚠️ make:request genera "return false": si no se cambia, todo da 403.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Las mismas reglas que antes pasábamos a $request->validate().
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:20'],
            'location' => ['required', 'string', 'max:120'],
            'starts_at' => ['required', 'date', 'after:now'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ];
    }

    /**
     * Mensajes personalizados (antes, 2.º argumento de validate()).
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'starts_at.after' => 'La actividad tiene que programarse en el futuro.',
        ];
    }

    /**
     * Nombres «humanos» de los campos (antes, 3.er argumento de validate()).
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'título',
            'description' => 'descripción',
            'location' => 'lugar',
            'starts_at' => 'fecha de inicio',
            'capacity' => 'plazas',
            'category_id' => 'categoría',
        ];
    }
}
