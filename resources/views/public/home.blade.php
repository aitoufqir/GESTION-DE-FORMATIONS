<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $locale === 'fr' ? 'Plateforme de formations' : 'Training Platform' }}
            </h2>
            <a class="text-sm text-gray-600" href="{{ route('public.trainings.index', ['locale' => $locale]) }}">
                {{ $locale === 'fr' ? 'Voir toutes les formations' : 'View all trainings' }}
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
            <section class="bg-gradient-to-r from-slate-900 to-slate-700 text-white rounded-2xl p-8 shadow hero-glow reveal-up wow-aurora">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold mb-3 text-glint">
                            {{ $locale === 'fr' ? 'Apprenez vite, progressez mieux.' : 'Learn fast, progress better.' }}
                        </h1>
                        <p class="text-slate-200 mb-6">
                            {{ $locale === 'fr'
                                ? 'Des formations concrètes, des sessions planifiées, et un suivi clair de vos inscriptions.'
                                : 'Practical trainings, scheduled sessions, and clear enrollment tracking.' }}
                        </p>
                        <div class="flex gap-3">
                            <a href="{{ route('public.trainings.index', ['locale' => $locale]) }}" class="px-4 py-2 bg-white text-slate-900 rounded btn-glow hover-lift shine-line">
                                {{ $locale === 'fr' ? 'Découvrir' : 'Explore' }}
                            </a>
                            <a href="{{ route('contact.show', ['locale' => $locale]) }}" class="px-4 py-2 border border-white rounded hover-lift">
                                {{ $locale === 'fr' ? 'Nous contacter' : 'Contact us' }}
                            </a>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div class="bg-white/10 rounded-xl p-4 reveal-up reveal-delay-1 float-slow wow-tilt">
                            <div class="text-2xl font-bold">{{ $trainings->count() }}</div>
                            <div class="text-sm text-slate-200">{{ $locale === 'fr' ? 'Formations' : 'Trainings' }}</div>
                        </div>
                        <div class="bg-white/10 rounded-xl p-4 reveal-up reveal-delay-2 wow-tilt">
                            <div class="text-2xl font-bold">+120</div>
                            <div class="text-sm text-slate-200">{{ $locale === 'fr' ? 'Participants' : 'Learners' }}</div>
                        </div>
                        <div class="bg-white/10 rounded-xl p-4 reveal-up reveal-delay-3 wow-tilt">
                            <div class="text-2xl font-bold">4.8/5</div>
                            <div class="text-sm text-slate-200">{{ $locale === 'fr' ? 'Satisfaction' : 'Satisfaction' }}</div>
                        </div>
                        <div class="bg-white/10 rounded-xl p-4 reveal-up reveal-delay-4 wow-tilt">
                            <div class="text-2xl font-bold">24/7</div>
                            <div class="text-sm text-slate-200">{{ $locale === 'fr' ? 'Support' : 'Support' }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="relative overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-br from-white via-white to-slate-50 p-6 shadow-lg wow-aurora">
                <div class="absolute -top-12 -right-10 h-36 w-36 rounded-full bg-slate-200/40 blur-2xl"></div>
                <div class="absolute -bottom-10 -left-12 h-32 w-32 rounded-full bg-amber-200/40 blur-2xl float-x"></div>
                <div class="relative flex flex-wrap items-center justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 text-glint">
                            {{ $locale === 'fr' ? 'Annonces' : 'Announcements' }}
                        </h3>
                        <p class="text-sm text-slate-500">
                            {{ $locale === 'fr' ? 'Infos rapides et messages importants.' : 'Quick updates and important notes.' }}
                        </p>
                    </div>
                    @if ($canManageAnnouncements)
                        <span class="text-xs uppercase tracking-widest bg-slate-900 text-white px-3 py-1 rounded-full shadow badge-pulse">
                            {{ $locale === 'fr' ? 'Mode admin' : 'Admin mode' }}
                        </span>
                    @endif
                </div>

                @if (session('status'))
                    <div class="relative mb-6 rounded-xl border border-emerald-100 bg-emerald-50/90 px-4 py-2 text-sm text-emerald-700 shadow-sm">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($canManageAnnouncements)
                    <form method="POST" action="{{ route('announcements.store', ['locale' => $locale]) }}" class="relative mb-6 rounded-xl border border-slate-200 bg-white/80 p-4 shadow-sm wow-tilt">
                        @csrf
                        <div class="flex flex-col md:flex-row gap-3">
                            <textarea
                                name="message"
                                rows="2"
                                class="flex-1 rounded-lg border border-slate-200 bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-900/40"
                                placeholder="{{ $locale === 'fr' ? 'Écrire un nouveau message...' : 'Write a new message...' }}"
                                required
                            >{{ old('message') }}</textarea>
                            <button type="submit" class="px-5 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800 hover-lift shadow">
                                {{ $locale === 'fr' ? 'Ajouter' : 'Add' }}
                            </button>
                        </div>
                        @error('message')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </form>
                @endif

                <div class="grid gap-4 relative">
                    @forelse ($announcements as $announcement)
                        @php
                            $wowDelay = match ($loop->iteration % 4) {
                                1 => 'wow-pop-delay-1',
                                2 => 'wow-pop-delay-2',
                                3 => 'wow-pop-delay-3',
                                default => '',
                            };
                        @endphp
                        <div class="rounded-2xl border border-slate-100 bg-white/90 p-4 shadow-sm flex flex-col md:flex-row md:items-start md:justify-between gap-4 wow-pop {{ $wowDelay }} wow-tilt">
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex h-2 w-2 rounded-full {{ $announcement->is_active ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                                    <span class="text-xs uppercase tracking-[0.2em] text-slate-400">
                                        {{ $locale === 'fr' ? 'Annonce' : 'Update' }}
                                    </span>
                                    @if ($canManageAnnouncements && !$announcement->is_active)
                                        <span class="text-xs text-amber-600 bg-amber-50 border border-amber-100 px-2 py-0.5 rounded-full">
                                            {{ $locale === 'fr' ? 'Masquée' : 'Hidden' }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-slate-800 text-sm md:text-base">{{ $announcement->message }}</p>
                                <div class="text-xs text-slate-500">
                                    {{ $announcement->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>

                            @if ($canManageAnnouncements)
                                <div class="flex flex-col gap-2 min-w-[180px]">
                                    <details class="rounded-lg border border-slate-200 bg-white px-3 py-2 shadow-sm">
                                        <summary class="cursor-pointer text-sm font-semibold text-slate-700">
                                            {{ $locale === 'fr' ? 'Éditer' : 'Edit' }}
                                        </summary>
                                        <form method="POST" action="{{ route('announcements.update', ['locale' => $locale, 'announcement' => $announcement->id]) }}" class="mt-3 space-y-3">
                                            @csrf
                                            @method('PUT')
                                            <textarea
                                                name="message"
                                                rows="2"
                                                class="w-full rounded-lg border border-slate-200 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-900/40"
                                                required
                                            >{{ old('message', $announcement->message) }}</textarea>
                                            <label class="flex items-center gap-2 text-xs text-slate-600">
                                                <input type="checkbox" name="is_active" value="1" {{ $announcement->is_active ? 'checked' : '' }}>
                                                {{ $locale === 'fr' ? 'Annonce visible' : 'Visible' }}
                                            </label>
                                            <button type="submit" class="w-full px-3 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800">
                                                {{ $locale === 'fr' ? 'Enregistrer' : 'Save' }}
                                            </button>
                                        </form>
                                    </details>

                                    @if ($canDeleteAnnouncements)
                                        <form method="POST" action="{{ route('announcements.destroy', ['locale' => $locale, 'announcement' => $announcement->id]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full px-3 py-2 text-sm text-red-600 border border-red-200 rounded-lg hover:bg-red-50">
                                                {{ $locale === 'fr' ? 'Supprimer' : 'Delete' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-sm text-slate-500">
                            {{ $locale === 'fr' ? 'Aucune annonce pour le moment.' : 'No announcements yet.' }}
                        </div>
                    @endforelse
                </div>
            </section>

            <section>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">{{ $locale === 'fr' ? 'Formations récentes' : 'Latest trainings' }}</h3>
                    <a class="text-sm text-gray-600" href="{{ route('public.trainings.index', ['locale' => $locale]) }}">
                        {{ $locale === 'fr' ? 'Tout voir' : 'See all' }}
                    </a>
                </div>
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
                        <a class="block p-4 bg-white shadow rounded reveal-up card-float {{ $delayClass }}" href="{{ route('public.trainings.show', ['locale' => $locale, 'slug' => $locale === 'fr' ? $training->slug_fr : $training->slug_en]) }}">
                            <h4 class="font-semibold mb-2">{{ $locale === 'fr' ? $training->title_fr : $training->title_en }}</h4>
                            <p class="text-sm text-gray-600">{{ $locale === 'fr' ? $training->short_description_fr : $training->short_description_en }}</p>
                        </a>
                    @endforeach
                </div>
            </section>

            <section>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">{{ $locale === 'fr' ? 'Derniers articles' : 'Latest posts' }}</h3>
                    <a class="text-sm text-gray-600" href="{{ route('public.posts.index', ['locale' => $locale]) }}">
                        {{ $locale === 'fr' ? 'Tout voir' : 'See all' }}
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($posts as $post)
                        @php
                            $delayClass = match ($loop->iteration % 4) {
                                1 => 'reveal-delay-1',
                                2 => 'reveal-delay-2',
                                3 => 'reveal-delay-3',
                                default => 'reveal-delay-4',
                            };
                        @endphp
                        <a class="block p-4 bg-white shadow rounded reveal-up card-float {{ $delayClass }}" href="{{ route('public.posts.show', ['locale' => $locale, 'slug' => $locale === 'fr' ? $post->slug_fr : $post->slug_en]) }}">
                            <h4 class="font-semibold mb-2">{{ $locale === 'fr' ? $post->title_fr : $post->title_en }}</h4>
                            <p class="text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($locale === 'fr' ? $post->content_fr : $post->content_en, 120) }}</p>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
