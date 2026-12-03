<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityResource;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API de solo lectura de las actividades (sesión 12). Crear, editar y borrar, en la sesión 13.
 */
class ActivityController extends Controller
{
    /**
     * GET /api/v1/activities?search=git&category=taller&per_page=5&from=2026-12-01&to=2026-12-31
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        // ⭐ Extra: filtros de fecha. Si no son válidos → 422 con los errores en JSON
        $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $activities = Activity::query()
            ->with(['category', 'organizer'])
            ->withCount('attendees')
            ->when($request->query('search'), fn ($query, $search) => $query->search($search))
            ->when($request->query('category'), fn ($query, $slug) => $query->whereRelation('category', 'slug', $slug))
            ->when($request->query('from'), fn ($query, $from) => $query->whereDate('starts_at', '>=', $from))
            ->when($request->query('to'), fn ($query, $to) => $query->whereDate('starts_at', '<=', $to))
            ->upcoming()
            ->orderBy('starts_at')
            ->paginate(self::perPage($request))
            ->withQueryString();   // los filtros siguen en links.next

        return ActivityResource::collection($activities);
    }

    /**
     * GET /api/v1/activities/{activity}. Si no existe, el binding responde 404 en JSON.
     */
    public function show(Activity $activity): ActivityResource
    {
        $activity->load(['category', 'organizer'])->loadCount('attendees');

        return ActivityResource::make($activity);
    }

    /**
     * Cuántas actividades por página: lo pide el cliente, pero siempre entre 1 y 50.
     * Sin límite, ?per_page=1000000 cargaría toda la tabla en memoria.
     */
    public static function perPage(Request $request): int
    {
        return min(max($request->integer('per_page', 10), 1), 50);
    }
}
