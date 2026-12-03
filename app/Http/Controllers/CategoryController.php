<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category): View
    {
        $activities = $category->activities()
            ->with(['category', 'organizer'])
            ->withCount('attendees')
            ->upcoming()
            ->orderBy('starts_at')
            ->get();

        return view('categories.show', compact('category', 'activities'));
    }
}
