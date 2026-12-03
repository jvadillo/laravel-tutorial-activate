<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityResource;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    /**
     * GET /api/v1/categories. Sin paginar: son pocas.
     */
    public function index(): AnonymousResourceCollection
    {
        return CategoryResource::collection(
            Category::withCount('activities')->orderBy('name')->get()
        );
    }

    /**
     * Reto: GET /api/v1/categories/{category:slug}/activities
     * Las actividades futuras de la categoría, con la misma estructura que el listado.
     */
    public function activities(Request $request, Category $category): AnonymousResourceCollection
    {
        $activities = $category->activities()
            ->with(['category', 'organizer'])
            ->withCount('attendees')
            ->upcoming()
            ->orderBy('starts_at')
            ->paginate(ActivityController::perPage($request))
            ->withQueryString();

        return ActivityResource::collection($activities);
    }
}
