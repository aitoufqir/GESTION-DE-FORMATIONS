<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ $locale === 'fr' ? 'Plateforme de formations' : 'Training Platform' }}
            </h2>
            <a class="text-sm text-rose-200 hover:text-white" href="{{ route('public.trainings.index', ['locale' => $locale]) }}">
                {{ $locale === 'fr' ? 'Voir toutes les formations' : 'View all trainings' }}
            </a>
        </div>
    </x-slot>

    <div class="py-8 dashboard-shell">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
            @auth
                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <section class="dashboard-card-soft rounded-2xl border border-amber-300/20 px-5 py-4 text-amber-50">
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-200">
                                    {{ $locale === 'fr' ? 'Vérification requise' : 'Verification required' }}
                                </p>
                                <p class="mt-1 text-sm text-slate-200">
                                    {{ $locale === 'fr'
                                        ? 'Confirmez votre email pour accéder au dashboard et aux espaces sécurisés.'
                                        : 'Verify your email to access the dashboard and secured areas.' }}
                                </p>
                            </div>
                            <form method="POST" action="{{ route('verification.send', ['locale' => $locale]) }}">
                                @csrf
                                <button type="submit" class="rounded-xl bg-amber-300 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-amber-200">
                                    {{ $locale === 'fr' ? 'Renvoyer le lien' : 'Resend link' }}
                                </button>
                            </form>
                        </div>
                    </section>
                @endif
            @endauth

            <section class="dashboard-hero rounded-[28px] p-8 md:p-10 reveal-up text-white">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                    <div class="relative z-10">
                        <span class="dashboard-pill inline-flex items-center rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.24em]">
                            {{ $locale === 'fr' ? 'Plateforme premium' : 'Premium platform' }}
                        </span>
                        <h1 class="mt-5 text-3xl md:text-5xl font-extrabold mb-4 text-white leading-tight drop-shadow-sm">
                            {{ $locale === 'fr' ? 'Apprenez vite, progressez mieux.' : 'Learn fast, progress better.' }}
                        </h1>
                        <p class="mb-7 max-w-xl text-slate-200 text-lg leading-8">
                            {{ $locale === 'fr'
                                ? 'Des formations concrètes, des sessions planifiées, et un suivi clair de vos inscriptions.'
                                : 'Practical trainings, scheduled sessions, and clear enrollment tracking.' }}
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('public.trainings.index', ['locale' => $locale]) }}" class="px-5 py-3 rounded-xl font-semibold bg-cyan-400 text-slate-950 btn-glow hover-lift shine-line border border-cyan-200 shadow-lg shadow-cyan-950/20">
                                {{ $locale === 'fr' ? 'Découvrir' : 'Explore' }}
                            </a>
                            <a href="{{ route('contact.show', ['locale' => $locale]) }}" class="dashboard-glass px-5 py-3 rounded-xl font-semibold text-white hover-lift">
                                {{ $locale === 'fr' ? 'Nous contacter' : 'Contact us' }}
                            </a>
                        </div>
                    </div>
                    <div class="relative z-10 grid grid-cols-2 gap-4 text-center">
                        <div class="dashboard-stat rounded-2xl p-5 reveal-up reveal-delay-1 float-slow wow-tilt text-left">
                            <div class="text-xs uppercase tracking-[0.2em] text-cyan-200/90">{{ $locale === 'fr' ? 'Catalogue' : 'Catalog' }}</div>
                            <div class="mt-3 text-3xl font-bold">{{ $trainings->count() }}</div>
                            <div class="mt-1 text-sm text-slate-200">{{ $locale === 'fr' ? 'Formations' : 'Trainings' }}</div>
                        </div>
                        <div class="dashboard-stat rounded-2xl p-5 reveal-up reveal-delay-2 wow-tilt text-left">
                            <div class="text-xs uppercase tracking-[0.2em] text-rose-200/90">{{ $locale === 'fr' ? 'Communauté' : 'Community' }}</div>
                            <div class="mt-3 text-3xl font-bold">+120</div>
                            <div class="mt-1 text-sm text-slate-200">{{ $locale === 'fr' ? 'Participants' : 'Learners' }}</div>
                        </div>
                        <div class="dashboard-stat rounded-2xl p-5 reveal-up reveal-delay-3 wow-tilt text-left">
                            <div class="text-xs uppercase tracking-[0.2em] text-amber-200/90">{{ $locale === 'fr' ? 'Qualité' : 'Quality' }}</div>
                            <div class="mt-3 text-3xl font-bold">4.8/5</div>
                            <div class="mt-1 text-sm text-slate-200">{{ $locale === 'fr' ? 'Satisfaction' : 'Satisfaction' }}</div>
                        </div>
                        <div class="dashboard-stat rounded-2xl p-5 reveal-up reveal-delay-4 wow-tilt text-left">
                            <div class="text-xs uppercase tracking-[0.2em] text-emerald-200/90">{{ $locale === 'fr' ? 'Assistance' : 'Support' }}</div>
                            <div class="mt-3 text-3xl font-bold">24/7</div>
                            <div class="mt-1 text-sm text-slate-200">{{ $locale === 'fr' ? 'Support' : 'Support' }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="dashboard-section rounded-[28px] p-6 md:p-8">
                <div class="absolute -top-12 -right-10 h-36 w-36 rounded-full bg-rose-700/20 blur-2xl"></div>
                <div class="absolute -bottom-10 -left-12 h-32 w-32 rounded-full bg-pink-600/20 blur-2xl float-x"></div>
                <div class="relative flex flex-wrap items-center justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-xl font-semibold text-white">
                            {{ $locale === 'fr' ? 'Annonces' : 'Announcements' }}
                        </h3>
                        <p class="mt-1 text-sm text-slate-300">
                            {{ $locale === 'fr' ? 'Infos rapides et messages importants.' : 'Quick updates and important notes.' }}
                        </p>
                    </div>
                    @if ($canManageAnnouncements)
                        <span class="text-xs uppercase tracking-widest bg-cyan-500 text-slate-950 px-3 py-1 rounded-full shadow badge-pulse font-bold">
                            {{ $locale === 'fr' ? 'Mode admin' : 'Admin mode' }}
                        </span>
                    @endif
                </div>

                <form method="GET" action="{{ route('home', ['locale' => $locale]) }}" class="mb-6">
                    <div class="flex flex-col gap-3 md:flex-row">
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            class="w-full rounded-xl border border-slate-700 bg-slate-950/80 px-4 py-3 text-slate-100 placeholder:text-slate-400 focus:border-cyan-300 focus:outline-none"
                            placeholder="{{ $locale === 'fr' ? 'Rechercher dans les annonces...' : 'Search announcements...' }}"
                        >
                        <div class="flex gap-3">
                            <button type="submit" class="rounded-xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">
                                {{ $locale === 'fr' ? 'Rechercher' : 'Search' }}
                            </button>
                            @if ($search !== '')
                                <a href="{{ route('home', ['locale' => $locale]) }}" class="rounded-xl border border-slate-600 px-5 py-3 font-semibold text-slate-100 transition hover:border-slate-400">
                                    {{ $locale === 'fr' ? 'Réinitialiser' : 'Reset' }}
                                </a>
                            @endif
                        </div>
                    </div>
                </form>

                @if (session('status'))
                    <div class="relative mb-6 rounded-xl border border-emerald-300/30 bg-emerald-950/40 px-4 py-3 text-sm text-emerald-100 shadow-sm">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($canManageAnnouncements)
                    <form method="POST" action="{{ route('announcements.store', ['locale' => $locale]) }}" class="dashboard-card-soft relative mb-6 rounded-2xl p-4 shadow-sm wow-pop">
                        @csrf
                        <div class="flex flex-col gap-3">
                            <textarea
                                name="message"
                                rows="2"
                                class="flex-1 rounded-xl border border-slate-700 bg-slate-950/80 px-4 py-3 text-slate-100 placeholder:text-slate-400 input-anim focus:border-cyan-300 focus:outline-none"
                                placeholder="{{ $locale === 'fr' ? 'Écrire un nouveau message...' : 'Write a new message...' }}"
                                required
                            >{{ old('message') }}</textarea>
                            <button type="submit" class="w-full md:w-auto md:self-end px-6 py-3 rounded-xl font-semibold bg-cyan-400 text-slate-950 btn-glow hover-lift shadow-lg shadow-cyan-950/25">
                                {{ $locale === 'fr' ? 'Ajouter' : 'Add' }}
                            </button>
                        </div>
                        @error('message')
                            <p class="text-sm text-red-300 mt-2">{{ $message }}</p>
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
                        <div class="dashboard-card rounded-2xl p-4 md:p-5 flex flex-col gap-4 wow-pop {{ $wowDelay }} wow-tilt">
                            @if ($canManageAnnouncements)
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                                    <details class="dashboard-details rounded-2xl px-4 py-3 shadow-sm md:max-w-xl">
                                        <summary class="dashboard-summary cursor-pointer text-sm font-semibold">
                                            {{ $locale === 'fr' ? 'Éditer' : 'Edit' }}
                                        </summary>
                                        <form method="POST" action="{{ route('announcements.update', ['locale' => $locale, 'announcement' => $announcement->id]) }}" class="mt-3 space-y-3">
                                            @csrf
                                            @method('PUT')
                                            <textarea
                                                name="message"
                                                rows="2"
                                                class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 input-anim focus:border-cyan-300 focus:outline-none"
                                                required
                                            >{{ old('message', $announcement->message) }}</textarea>
                                            <label class="flex items-center gap-2 text-xs text-slate-300">
                                                <input type="checkbox" name="is_active" value="1" {{ $announcement->is_active ? 'checked' : '' }}>
                                                {{ $locale === 'fr' ? 'Annonce visible' : 'Visible' }}
                                            </label>
                                            <button type="submit" class="w-full px-3 py-2 rounded-xl text-sm font-semibold bg-amber-300 text-slate-950 hover:bg-amber-200 transition">
                                                {{ $locale === 'fr' ? 'Enregistrer' : 'Save' }}
                                            </button>
                                        </form>
                                    </details>

                                    @if ($canDeleteAnnouncements)
                                        <form method="POST" action="{{ route('announcements.destroy', ['locale' => $locale, 'announcement' => $announcement->id]) }}" class="md:shrink-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full md:w-auto px-4 py-3 rounded-xl text-sm font-semibold bg-rose-500 text-white hover:bg-rose-400 transition">
                                                {{ $locale === 'fr' ? 'Supprimer' : 'Delete' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endif

                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex h-2.5 w-2.5 rounded-full {{ $announcement->is_active ? 'bg-emerald-400 shadow shadow-emerald-500/30' : 'bg-slate-400' }}"></span>
                                    <span class="text-xs uppercase tracking-[0.2em] text-cyan-200">
                                        {{ $locale === 'fr' ? 'Annonce' : 'Update' }}
                                    </span>
                                    @if ($canManageAnnouncements && !$announcement->is_active)
                                        <span class="text-xs text-slate-200 bg-slate-800 border border-slate-600 px-2 py-0.5 rounded-full">
                                            {{ $locale === 'fr' ? 'Masquée' : 'Hidden' }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-slate-100 text-sm md:text-base leading-7">{{ $announcement->message }}</p>
                                <div class="text-xs text-slate-400">
                                    {{ $announcement->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-slate-300">
                            {{ $search !== ''
                                ? ($locale === 'fr' ? 'Aucune annonce ne correspond à votre recherche.' : 'No announcements match your search.')
                                : ($locale === 'fr' ? 'Aucune annonce pour le moment.' : 'No announcements yet.') }}
                        </div>
                    @endforelse
                </div>
            </section>

            <section>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-white">{{ $locale === 'fr' ? 'Formations récentes' : 'Latest trainings' }}</h3>
                    <a class="dashboard-link text-sm inline-block" href="{{ route('public.trainings.index', ['locale' => $locale]) }}">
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
                        <a class="dashboard-card block p-5 rounded-2xl reveal-up card-float {{ $delayClass }} hover:border-cyan-300/40" href="{{ route('public.trainings.show', ['locale' => $locale, 'slug' => $locale === 'fr' ? $training->slug_fr : $training->slug_en]) }}">
                            <div class="mb-4 inline-flex rounded-full bg-cyan-500/12 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-cyan-200">
                                {{ $locale === 'fr' ? 'Formation' : 'Training' }}
                            </div>
                            <h4 class="font-semibold mb-2 text-white">{{ $locale === 'fr' ? $training->title_fr : $training->title_en }}</h4>
                            <p class="text-sm text-slate-300 leading-6">{{ $locale === 'fr' ? $training->short_description_fr : $training->short_description_en }}</p>
                        </a>
                    @endforeach
                </div>
            </section>

            <section>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-white">{{ $locale === 'fr' ? 'Derniers articles' : 'Latest posts' }}</h3>
                    <a class="dashboard-link text-sm inline-block" href="{{ route('public.posts.index', ['locale' => $locale]) }}">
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
                        <a class="dashboard-card block p-5 rounded-2xl reveal-up card-float {{ $delayClass }} hover:border-amber-300/40" href="{{ route('public.posts.show', ['locale' => $locale, 'slug' => $locale === 'fr' ? $post->slug_fr : $post->slug_en]) }}">
                            <div class="mb-4 inline-flex rounded-full bg-amber-400/12 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-amber-200">
                                {{ $locale === 'fr' ? 'Article' : 'Post' }}
                            </div>
                            <h4 class="font-semibold mb-2 text-white">{{ $locale === 'fr' ? $post->title_fr : $post->title_en }}</h4>
                            <p class="text-sm text-slate-300 leading-6">{{ \Illuminate\Support\Str::limit($locale === 'fr' ? $post->content_fr : $post->content_en, 120) }}</p>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
