<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'email', 'subject', 'message'])]
class ContactMessage extends Model
{
    /**
     * Valores permitidos para el asunto, con su etiqueta para el <select>.
     *
     * @var array<string, string>
     */
    public const SUBJECTS = [
        'duda' => 'Duda',
        'propuesta' => 'Propuesta',
        'incidencia' => 'Incidencia',
    ];
}
