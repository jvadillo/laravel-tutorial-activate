<?php

namespace App\Http\Resources;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * El «contrato» de la API: decide qué datos de una actividad salen en el JSON y cómo.
 * Lo que no esté aquí (user_id, created_at, el email del organizador…) no sale.
 *
 * @mixin Activity
 */
class ActivityResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'starts_at' => $this->starts_at->toIso8601String(),   // "2026-12-10T16:00:00+00:00": JavaScript lo entiende
            'capacity' => $this->capacity,
            // whenCounted: solo salen si se contó con withCount('attendees') / loadCount('attendees')
            'attendees_count' => $this->whenCounted('attendees'),
            'available_spots' => $this->whenCounted('attendees', fn (int $count) => max(0, $this->capacity - $count)),
            // whenLoaded: solo salen si se cargaron con with() / load(), sin lanzar consultas de más
            'category' => CategoryResource::make($this->whenLoaded('category')),
            'organizer' => UserResource::make($this->whenLoaded('organizer')),   // id y name, sin email
            'links' => [
                'self' => route('api.v1.activities.show', $this->resource),
                'web' => route('activities.show', $this->resource),
            ],
        ];
    }
}
