<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view categories')->only(['index']);
        $this->middleware('permission:create categories')->only(['create', 'store']);
        $this->middleware('permission:edit categories')->only(['edit', 'update']);
        $this->middleware('permission:delete categories')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->orderBy('name_fr')
            ->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_fr' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
        ]);

        $baseFr = Str::slug($data['name_fr']);
        $baseEn = Str::slug($data['name_en']);
        $data['slug_fr'] = generate_unique_slug(Category::class, 'slug_fr', $baseFr);
        $data['slug_en'] = generate_unique_slug(Category::class, 'slug_en', $baseEn);

        Category::create($data);

        return redirect()
            ->route('admin.categories.index', ['locale' => app()->getLocale()])
            ->with('status', 'Catégorie créée avec succès.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name_fr' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
        ]);

        $baseFr = Str::slug($data['name_fr']);
        $baseEn = Str::slug($data['name_en']);
        $data['slug_fr'] = generate_unique_slug(Category::class, 'slug_fr', $baseFr, $category->id);
        $data['slug_en'] = generate_unique_slug(Category::class, 'slug_en', $baseEn, $category->id);

        $category->update($data);

        return redirect()
            ->route('admin.categories.index', ['locale' => app()->getLocale()])
            ->with('status', 'Catégorie mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()
            ->route('admin.categories.index', ['locale' => app()->getLocale()])
            ->with('status', 'Catégorie supprimée.');
    }
}
