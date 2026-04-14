<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight reveal-down">
            {{ $locale === 'fr' ? 'Blog' : 'Blog' }}
        </h2>
    </x-slot>

    <div class="py-8 pro-surface">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                @php
                    $delayClass = match ($loop->iteration % 4) {
                        1 => 'reveal-delay-1',
                        2 => 'reveal-delay-2',
                        3 => 'reveal-delay-3',
                        default => 'reveal-delay-4',
                    };
                @endphp
                <a class="block p-4 luxe-card rounded-2xl reveal-up card-float {{ $delayClass }}" href="{{ route('public.posts.show', ['locale' => $locale, 'slug' => $locale === 'fr' ? $post->slug_fr : $post->slug_en]) }}">
                    <h3 class="font-semibold text-lg mb-2 text-white">
                        {{ $locale === 'fr' ? $post->title_fr : $post->title_en }}
                    </h3>
                    <p class="text-sm text-slate-300">
                        {{ \Illuminate\Support\Str::limit($locale === 'fr' ? $post->content_fr : $post->content_en, 120) }}
                    </p>
                </a>
            @endforeach
        </div>

        <div class="mt-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{ $posts->links() }}
        </div>
    </div>
</x-app-layout>
