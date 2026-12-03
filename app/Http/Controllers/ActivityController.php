<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\UpdateActivityRequest;
use App\Models\Activity;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $activities = Activity::with(['category', 'organizer'])
            ->withCount('attendees')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->paginate(8)
            ->withQueryString();

        return view('activities.index', compact('activities'));
    }

    public function show(Activity $activity): View
    {
        $activity->load(['category', 'organizer', 'attendees']);   // eager loading a posteriori

        return view('activities.show', compact('activity'));
    }

    public function create(): View
    {
        return view('activities.create', [
            'activity' => new Activity,   // actividad vacía y sin guardar: así _form siempre tiene $activity
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Cuando se ejecuta, StoreActivityRequest ya ha validado los datos.
     */
    public function store(StoreActivityRequest $request): RedirectResponse
    {
        // Organiza quien ha iniciado sesión. Nunca es null: store tiene el middleware auth.
        // validated(), nunca all(): lo que no está en las reglas no llega a la BD
        $activity = $request->user()->organizedActivities()->create($request->validated());

        // Patrón POST/Redirect/GET + mensaje flash
        return redirect()->route('activities.show', $activity)
            ->with('success', 'Actividad publicada.');
    }

    public function edit(Activity $activity): View
    {
        // ¿Puede actualizar esta actividad? (ActivityPolicy@update). Si no → 403.
        // 'update' y no 'edit': el formulario de edición sirve para actualizar, es el mismo permiso.
        Gate::authorize('update', $activity);

        return view('activities.edit', [
            'activity' => $activity,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * La autorización la hace UpdateActivityRequest::authorize(), antes de validar.
     */
    public function update(UpdateActivityRequest $request, Activity $activity): RedirectResponse
    {
        $activity->update($request->validated());

        return redirect()->route('activities.show', $activity)
            ->with('success', 'Actividad actualizada.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        Gate::authorize('delete', $activity);   // ActivityPolicy@delete

        // Las inscripciones se borran solas: cascadeOnDelete en activity_user
        $activity->delete();

        return redirect()->route('activities.index')
            ->with('success', 'Actividad eliminada.');
    }
}
