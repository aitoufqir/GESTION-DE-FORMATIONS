<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Training;
use Illuminate\View\View;

class TrainingPublicController extends Controller
{
    public function index(string $locale): View
    {
        $trainings = Training::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->paginate(9);

        $seoTitle = $locale === 'fr' ? 'Formations' : 'Trainings';
        $metaDescription = $locale === 'fr'
            ? 'Découvrez nos formations publiées.'
            : 'Discover our published trainings.';

        return view('public.trainings.index', compact('trainings', 'locale', 'seoTitle', 'metaDescription'));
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
