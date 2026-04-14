<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingPublicController extends Controller
{
    public function index(Request $request, string $locale): View
    {
        $search = trim((string) $request->string('q'));

        $trainings = Training::query()
            ->where('status', 'published')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('title_fr', 'like', '%' . $search . '%')
                        ->orWhere('title_en', 'like', '%' . $search . '%')
                        ->orWhere('short_description_fr', 'like', '%' . $search . '%')
                        ->orWhere('short_description_en', 'like', '%' . $search . '%')
                        ->orWhere('level', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $seoTitle = $locale === 'fr' ? 'Formations' : 'Trainings';
        $metaDescription = $locale === 'fr'
            ? 'Découvrez nos formations publiées.'
            : 'Discover our published trainings.';

        return view('public.trainings.index', compact('trainings', 'locale', 'search', 'seoTitle', 'metaDescription'));
    }

    public function show(string $locale, string $slug): View
    {
        $column = $locale === 'fr' ? 'slug_fr' : 'slug_en';

        $training = Training::query()
            ->where('status', 'published')
            ->where($column, $slug)
            ->firstOrFail();

        $seoTitle = $locale === 'fr'
            ? ($training->seo_title_fr ?: $training->title_fr)
            : ($training->seo_title_en ?: $training->title_en);
        $metaDescription = $locale === 'fr'
            ? ($training->meta_description_fr ?: $training->short_description_fr)
            : ($training->meta_description_en ?: $training->short_description_en);

        return view('public.trainings.show', compact('training', 'locale', 'seoTitle', 'metaDescription'));
    }
}
