<?php

namespace App\Models;

use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * read_at está en Fillable porque su valor lo construimos nosotros (now() o null),
 * nunca viene directamente de lo que envía el usuario.
 */
#[Fillable(['name', 'email', 'subject', 'message', 'read_at'])]
class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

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

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /**
     * Mensajes sin leer: ContactMessage::unread()->count().
     */
    #[Scope]
    protected function unread(Builder $query): void
    {
        $query->whereNull('read_at');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}
