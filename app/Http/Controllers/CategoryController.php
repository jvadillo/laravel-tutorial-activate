<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category): View
    {
        $activities = Activity::where('category_id', $category->id)
            ->orderBy('starts_at')
            ->get();

        return view('categories.show', compact('category', 'activities'));
    }
}
