<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Training;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];

        $urls[] = url('/fr');
        $urls[] = url('/en');
        $urls[] = url('/fr/formations');
        $urls[] = url('/en/trainings');
        $urls[] = url('/fr/blog');
        $urls[] = url('/en/blog');

        $trainings = Training::query()
            ->where('status', 'published')
            ->get(['slug_fr', 'slug_en', 'updated_at']);

        foreach ($trainings as $training) {
            $urls[] = url('/fr/formations/' . $training->slug_fr);
            $urls[] = url('/en/trainings/' . $training->slug_en);
        }

        $posts = Post::query()
            ->where('status', 'published')
            ->get(['slug_fr', 'slug_en', 'updated_at']);

        foreach ($posts as $post) {
            $urls[] = url('/fr/blog/' . $post->slug_fr);
            $urls[] = url('/en/blog/' . $post->slug_en);
        }

        $xml = view('sitemap', compact('urls'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
