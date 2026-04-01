<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight reveal-down">
            {{ $locale === 'fr' ? $training->title_fr : $training->title_en }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-6 reveal-up">
                <p class="text-gray-700 mb-4">
                    {{ $locale === 'fr' ? $training->short_description_fr : $training->short_description_en }}
                </p>
                <div class="prose max-w-none">
                    {!! nl2br(e($locale === 'fr' ? $training->description_fr : $training->description_en)) !!}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
