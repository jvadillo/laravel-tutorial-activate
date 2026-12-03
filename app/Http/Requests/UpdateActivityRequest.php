<?php

namespace App\Http\Requests;

/**
 * Hereda rules(), messages() y attributes() de StoreActivityRequest.
 * Solo cambia authorize(): editar exige permiso sobre ESTA actividad.
 */
class UpdateActivityRequest extends StoreActivityRequest
{
    /**
     * Se ejecuta antes que rules(): si devuelve false → 403.
     * Hace falta aunque edit() ya esté protegido: el PUT se puede enviar sin pasar por el formulario.
     */
    public function authorize(): bool
    {
        // $this->route('activity'): la actividad de la URL {activity}, ya convertida en modelo
        return $this->user()->can('update', $this->route('activity'));
    }
}
