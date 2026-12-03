<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Gestión de categorías en /admin/categories. Todas las rutas están dentro del grupo
 * con los middleware auth y admin: aquí no hace falta comprobar nada más.
 */
class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            // withCount: añade activities_count a cada categoría con una sola consulta
            'categories' => Category::withCount('activities')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', ['category' => new Category]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        // ...$array desempaqueta los campos validados y añadimos el slug generado («Robótica» → robotica)
        Category::create([
            ...$request->validated(),
            'slug' => Str::slug($request->validated('name')),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoría creada.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', ['category' => $category]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update([
            ...$request->validated(),
            'slug' => Str::slug($request->validated('name')),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoría actualizada.');
    }

    /**
     * La clave foránea activities.category_id es restrictOnDelete(): borrar una categoría
     * con actividades lanzaría una excepción. Lo comprobamos antes y avisamos.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $activitiesCount = $category->activities()->count();

        if ($activitiesCount > 0) {
            return back()->with('error', "No se puede borrar «{$category->name}» porque tiene {$activitiesCount} actividades.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoría eliminada.');
    }
}
