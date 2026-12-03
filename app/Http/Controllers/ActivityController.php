<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\UpdateActivityRequest;
use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        // ⚠️ Provisional: hasta la sesión 8 (autenticación) organiza el usuario demo
        $organizer = User::where('email', 'demo@activate.test')->firstOrFail();

        // validated(), nunca all(): lo que no está en las reglas no llega a la BD
        $activity = $organizer->organizedActivities()->create($request->validated());

        // Patrón POST/Redirect/GET + mensaje flash
        return redirect()->route('activities.show', $activity)
            ->with('success', 'Actividad publicada.');
    }

    public function edit(Activity $activity): View
    {
        return view('activities.edit', [
            'activity' => $activity,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateActivityRequest $request, Activity $activity): RedirectResponse
    {
        $activity->update($request->validated());

        return redirect()->route('activities.show', $activity)
            ->with('success', 'Actividad actualizada.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        // Las inscripciones se borran solas: cascadeOnDelete en activity_user
        $activity->delete();

        return redirect()->route('activities.index')
            ->with('success', 'Actividad eliminada.');
    }
}
