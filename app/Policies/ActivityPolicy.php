<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\User;

/**
 * Las reglas de autorización de las actividades, en un único sitio.
 * Laravel la encuentra sola por el nombre: Activity → ActivityPolicy.
 * Si un método no existe, Laravel deniega.
 */
class ActivityPolicy
{
    /**
     * Se ejecuta ANTES que update() o delete(): la administración puede con todo.
     *
     * ⚠️ Devuelve null («yo no decido»), no false: un false prohibiría todo
     * a quien no es administración, ¡también editar lo suyo!
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->is_admin) {
            return true;
        }

        return null;
    }

    /**
     * ¿Puede $user editar $activity? Solo quien la organiza.
     */
    public function update(User $user, Activity $activity): bool
    {
        return $user->id === $activity->user_id;
    }

    /**
     * ¿Puede $user borrar $activity? Solo quien la organiza.
     */
    public function delete(User $user, Activity $activity): bool
    {
        return $user->id === $activity->user_id;
    }
}
