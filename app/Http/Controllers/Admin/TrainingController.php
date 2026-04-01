<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Training;
use App\Enums\TrainingStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TrainingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $trainings = Training::query()
            ->with('category')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.trainings.index', compact('trainings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::query()->orderBy('name_fr')->get();
        $statuses = TrainingStatus::cases();

        return view('admin.trainings.create', compact('categories', 'statuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title_fr' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'short_description_fr' => ['required', 'string', 'max:255'],
            'short_description_en' => ['required', 'string', 'max:255'],
            'description_fr' => ['required', 'string'],
            'description_en' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_hours' => ['required', 'integer', 'min:1'],
            'level' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
            'seo_title_fr' => ['nullable', 'string', 'max:255'],
            'seo_title_en' => ['nullable', 'string', 'max:255'],
            'meta_description_fr' => ['nullable', 'string', 'max:255'],
            'meta_description_en' => ['nullable', 'string', 'max:255'],
        ]);

        $baseFr = Str::slug($data['title_fr']);
        $baseEn = Str::slug($data['title_en']);
        $data['slug_fr'] = generate_unique_slug(Training::class, 'slug_fr', $baseFr);
        $data['slug_en'] = generate_unique_slug(Training::class, 'slug_en', $baseEn);

        Training::create($data);

        return redirect()
            ->route('admin.trainings.index', ['locale' => app()->getLocale()])
            ->with('status', 'Formation créée avec succès.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Training $training): View
    {
        $categories = Category::query()->orderBy('name_fr')->get();
        $statuses = TrainingStatus::cases();

        return view('admin.trainings.edit', compact('training', 'categories', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Training $training): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title_fr' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'short_description_fr' => ['required', 'string', 'max:255'],
            'short_description_en' => ['required', 'string', 'max:255'],
            'description_fr' => ['required', 'string'],
            'description_en' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_hours' => ['required', 'integer', 'min:1'],
            'level' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
            'seo_title_fr' => ['nullable', 'string', 'max:255'],
            'seo_title_en' => ['nullable', 'string', 'max:255'],
            'meta_description_fr' => ['nullable', 'string', 'max:255'],
            'meta_description_en' => ['nullable', 'string', 'max:255'],
        ]);

        $baseFr = Str::slug($data['title_fr']);
        $baseEn = Str::slug($data['title_en']);
        $data['slug_fr'] = generate_unique_slug(Training::class, 'slug_fr', $baseFr, $training->id);
        $data['slug_en'] = generate_unique_slug(Training::class, 'slug_en', $baseEn, $training->id);

        $training->update($data);

        return redirect()
            ->route('admin.trainings.index', ['locale' => app()->getLocale()])
            ->with('status', 'Formation mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Training $training): RedirectResponse
    {
        $training->delete();

        return redirect()
            ->route('admin.trainings.index', ['locale' => app()->getLocale()])
            ->with('status', 'Formation supprimée.');
    }
}
