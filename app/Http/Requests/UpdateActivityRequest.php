<?php

namespace App\Http\Requests;

/**
 * De momento, idéntica a StoreActivityRequest: hereda authorize(), rules(),
 * messages() y attributes(). En la sesión 9 cambiará authorize() (solo quien
 * organiza podrá editar) y en la 10 se añadirá una regla para el aforo.
 */
class UpdateActivityRequest extends StoreActivityRequest
{
    //
}
