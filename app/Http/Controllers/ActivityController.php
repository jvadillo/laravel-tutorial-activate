<?php

namespace App\Http\Controllers;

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
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:20'],
            'location' => ['required', 'string', 'max:120'],
            'starts_at' => ['required', 'date', 'after:now'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ], [
            'starts_at.after' => 'La actividad tiene que programarse en el futuro.',
        ], [
            'title' => 'título',
            'description' => 'descripción',
            'location' => 'lugar',
            'starts_at' => 'fecha de inicio',
            'capacity' => 'plazas',
            'category_id' => 'categoría',
        ]);

        // ⚠️ Provisional: hasta la sesión 8 (autenticación) organiza el usuario demo
        $organizer = User::where('email', 'demo@activate.test')->firstOrFail();

        // Guardamos $validated, nunca $request->all(): lo que no está en las reglas no llega a la BD
        $activity = $organizer->organizedActivities()->create($validated);

        // Patrón POST/Redirect/GET + mensaje flash
        return redirect()->route('activities.show', $activity)
            ->with('success', 'Actividad publicada.');
    }
}
