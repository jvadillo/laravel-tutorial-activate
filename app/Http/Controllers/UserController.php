<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(User $user): View
    {
        $activities = $user->organizedActivities()
            ->with(['category', 'organizer'])
            ->withCount('attendees')
            ->upcoming()
            ->orderBy('starts_at')
            ->get();

        $joinedActivitiesCount = $user->joinedActivities()->count();

        return view('users.show', compact('user', 'activities', 'joinedActivitiesCount'));
    }
}
