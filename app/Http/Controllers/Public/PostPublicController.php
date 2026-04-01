<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class PostPublicController extends Controller
{
    public function index(string $locale): View
    {
        $posts = Post::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->paginate(9);

        $seoTitle = 'Blog';
        $metaDescription = $locale === 'fr'
            ? 'Nos derniers articles.'
            : 'Our latest posts.';

        return view('public.posts.index', compact('posts', 'locale', 'seoTitle', 'metaDescription'));
    }

    public function show(string $locale, string $slug): View
    {
        $column = $locale === 'fr' ? 'slug_fr' : 'slug_en';

        $post = Post::query()
            ->where('status', 'published')
            ->where($column, $slug)
            ->firstOrFail();

        $seoTitle = $locale === 'fr'
            ? ($post->seo_title_fr ?: $post->title_fr)
            : ($post->seo_title_en ?: $post->title_en);
        $metaDescription = $locale === 'fr'
            ? ($post->meta_description_fr ?: \Illuminate\Support\Str::limit($post->content_fr, 155))
            : ($post->meta_description_en ?: \Illuminate\Support\Str::limit($post->content_en, 155));

        return view('public.posts.show', compact('post', 'locale', 'seoTitle', 'metaDescription'));
    }
}
