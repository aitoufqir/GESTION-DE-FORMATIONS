<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Enums\PostStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view posts')->only(['index']);
        $this->middleware('permission:create posts')->only(['create', 'store']);
        $this->middleware('permission:edit posts')->only(['edit', 'update']);
        $this->middleware('permission:delete posts')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $posts = Post::query()
            ->with(['category', 'author'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::query()->orderBy('name_fr')->get();
        $statuses = PostStatus::cases();

        return view('admin.posts.create', compact('categories', 'statuses'));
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
            'content_fr' => ['required', 'string'],
            'content_en' => ['required', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
            'seo_title_fr' => ['nullable', 'string', 'max:255'],
            'seo_title_en' => ['nullable', 'string', 'max:255'],
            'meta_description_fr' => ['nullable', 'string', 'max:255'],
            'meta_description_en' => ['nullable', 'string', 'max:255'],
        ]);

        $baseFr = Str::slug($data['title_fr']);
        $baseEn = Str::slug($data['title_en']);
        $data['slug_fr'] = generate_unique_slug(Post::class, 'slug_fr', $baseFr);
        $data['slug_en'] = generate_unique_slug(Post::class, 'slug_en', $baseEn);
        $data['author_id'] = auth()->id();

        Post::create($data);

        return redirect()
            ->route('admin.posts.index', ['locale' => app()->getLocale()])
            ->with('status', 'Article créé.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): View
    {
        $categories = Category::query()->orderBy('name_fr')->get();
        $statuses = PostStatus::cases();

        return view('admin.posts.edit', compact('post', 'categories', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title_fr' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'content_fr' => ['required', 'string'],
            'content_en' => ['required', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
            'seo_title_fr' => ['nullable', 'string', 'max:255'],
            'seo_title_en' => ['nullable', 'string', 'max:255'],
            'meta_description_fr' => ['nullable', 'string', 'max:255'],
            'meta_description_en' => ['nullable', 'string', 'max:255'],
        ]);

        $baseFr = Str::slug($data['title_fr']);
        $baseEn = Str::slug($data['title_en']);
        $data['slug_fr'] = generate_unique_slug(Post::class, 'slug_fr', $baseFr, $post->id);
        $data['slug_en'] = generate_unique_slug(Post::class, 'slug_en', $baseEn, $post->id);

        $post->update($data);

        return redirect()
            ->route('admin.posts.index', ['locale' => app()->getLocale()])
            ->with('status', 'Article mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('admin.posts.index', ['locale' => app()->getLocale()])
            ->with('status', 'Article supprimé.');
    }
}
