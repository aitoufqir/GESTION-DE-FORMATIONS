<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight reveal-down">
            {{ $locale === 'fr' ? 'Formations' : 'Trainings' }}
        </h2>
    </x-slot>

    <div class="py-8 pro-surface">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-slate-700 text-white p-8 hero-glow reveal-up">
                <div class="absolute inset-0 bg-grid opacity-40"></div>
                <div class="relative">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                        <div>
                            <h2 class="text-3xl md:text-4xl font-bold mb-2">
                                {{ $locale === 'fr' ? 'Catalogue des formations' : 'Training catalog' }}
                            </h2>
                            <p class="text-slate-200 max-w-2xl">
                                {{ $locale === 'fr'
                                    ? 'Des parcours concrets, organisés par catégories, avec sessions planifiées.'
                                    : 'Practical paths organized by category with scheduled sessions.' }}
                            </p>
                        </div>
                        <div class="bg-white/10 rounded-xl p-4 text-center min-w-[180px] reveal-up reveal-delay-2">
                            <div class="text-3xl font-bold">{{ $trainings->total() }}</div>
                            <div class="text-sm text-slate-200">
                                {{ $locale === 'fr' ? 'Formations disponibles' : 'Available trainings' }}
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="luxe-card rounded-2xl p-5 reveal-up">
                <form method="GET" action="{{ route('public.trainings.index', ['locale' => $locale]) }}" class="flex flex-col gap-3 md:flex-row">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-4 py-3 text-slate-100 placeholder:text-slate-400 focus:border-cyan-300 focus:outline-none"
                        placeholder="{{ $locale === 'fr' ? 'Rechercher une formation, niveau ou mot-clé...' : 'Search a training, level, or keyword...' }}"
                    >
                    <div class="flex gap-3">
                        <button type="submit" class="rounded-xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">
                            {{ $locale === 'fr' ? 'Rechercher' : 'Search' }}
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('public.trainings.index', ['locale' => $locale]) }}" class="rounded-xl border border-slate-600 px-5 py-3 font-semibold text-slate-100 transition hover:border-slate-400">
                                {{ $locale === 'fr' ? 'Réinitialiser' : 'Reset' }}
                            </a>
                        @endif
                    </div>
                </form>
            </section>

            @if ($trainings->count() === 0)
                <div class="luxe-card rounded-xl p-8 text-center reveal-up">
                    <p class="text-slate-300">
                        {{ $search !== ''
                            ? ($locale === 'fr' ? 'Aucune formation ne correspond à votre recherche.' : 'No trainings match your search.')
                            : ($locale === 'fr' ? 'Aucune formation publiée pour le moment.' : 'No trainings published yet.') }}
                    </p>
                    <a class="inline-block mt-4 px-4 py-2 bg-slate-900 text-white rounded btn-glow hover-lift" href="{{ route('contact.show', ['locale' => $locale]) }}">
                        {{ $locale === 'fr' ? 'Nous contacter' : 'Contact us' }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($trainings as $training)
                        @php
                            $delayClass = match ($loop->iteration % 4) {
                                1 => 'reveal-delay-1',
                                2 => 'reveal-delay-2',
                                3 => 'reveal-delay-3',
                                default => 'reveal-delay-4',
                            };
                        @endphp
                        <a class="block p-5 luxe-card rounded-xl reveal-up card-float {{ $delayClass }}" href="{{ route('public.trainings.show', ['locale' => $locale, 'slug' => $locale === 'fr' ? $training->slug_fr : $training->slug_en]) }}">
                            <div class="text-xs uppercase tracking-widest text-rose-200 mb-2">
                                {{ $training->level }}
                            </div>
                            <h3 class="font-semibold text-lg mb-2 text-white">
                                {{ $locale === 'fr' ? $training->title_fr : $training->title_en }}
                            </h3>
                            <p class="text-sm text-slate-300 mb-4">
                                {{ $locale === 'fr' ? $training->short_description_fr : $training->short_description_en }}
                            </p>
                            <div class="flex items-center justify-between text-sm text-rose-100">
                                <span>{{ format_price($training->price) }}</span>
                                <span>{{ $training->duration_hours }}h</span>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $trainings->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
