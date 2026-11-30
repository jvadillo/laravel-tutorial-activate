<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $activities = Activity::with(['category', 'organizer'])
            ->withCount('attendees')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->take(3)
            ->get();

        return view('home', compact('activities'));
    }
}
