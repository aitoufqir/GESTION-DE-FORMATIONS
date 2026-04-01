<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight reveal-down">
            {{ $locale === 'fr' ? $post->title_fr : $post->title_en }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-6 reveal-up">
                <div class="prose max-w-none">
                    {!! nl2br(e($locale === 'fr' ? $post->content_fr : $post->content_en)) !!}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
