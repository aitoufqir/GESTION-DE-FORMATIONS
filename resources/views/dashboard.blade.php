<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 reveal-down">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-rose-300">Control Center</p>
                <h2 class="font-semibold text-3xl text-white leading-tight">
                    {{ __('Dashboard') }}
                </h2>
            </div>
            <div class="hidden md:flex items-center gap-2 rounded-full border border-rose-300/30 bg-slate-800 px-4 py-2 text-sm text-rose-100">
                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-rose-400 pulse-soft"></span>
                Interface active
            </div>
        </div>
    </x-slot>

    <div class="py-12 pro-surface">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <section class="relative overflow-hidden rounded-[28px] pro-panel px-8 py-10 shadow-2xl reveal-up">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(251,113,133,0.28),transparent_28%),radial-gradient(circle_at_bottom_right,rgba(244,114,182,0.18),transparent_30%)]"></div>
                <div class="relative grid gap-8 md:grid-cols-[1.3fr_0.9fr] md:items-center">
                    <div class="space-y-4">
                        <p class="text-sm uppercase tracking-[0.35em] text-rose-100">Admin space</p>
                        <h3 class="text-4xl font-black text-white">Une interface claire, visible et elegante.</h3>
                        <p class="max-w-2xl text-base text-slate-100">
                            Suivi rapide des formations, ambiance premium rose/noir, et animations fluides qui donnent du rythme a l'espace admin.
                        </p>
                        <div class="flex flex-wrap gap-3 pt-2">
                            <a href="{{ route('public.trainings.index', ['locale' => app()->getLocale()]) }}" class="rounded-xl bg-rose-700 px-5 py-3 font-semibold text-white hover-lift move-hover">
                                Voir les formations
                            </a>
                            <a href="{{ route('profile.edit', ['locale' => app()->getLocale()]) }}" class="rounded-xl border border-slate-400 bg-slate-950 px-5 py-3 font-semibold text-white hover-lift move-hover">
                                Mon profil
                            </a>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-2xl pro-stat p-4 text-white reveal-up reveal-delay-1 move-hover">
                            <div class="text-3xl font-black">24/7</div>
                            <div class="mt-1 text-sm text-rose-100">Suivi actif</div>
                        </div>
                        <div class="rounded-2xl pro-stat p-4 text-white reveal-up reveal-delay-2 move-hover">
                            <div class="text-3xl font-black">+100</div>
                            <div class="mt-1 text-sm text-rose-100">Interactions</div>
                        </div>
                        <div class="rounded-2xl pro-stat p-4 text-white reveal-up reveal-delay-3 move-hover">
                            <div class="text-3xl font-black">Fast</div>
                            <div class="mt-1 text-sm text-rose-100">Navigation</div>
                        </div>
                        <div class="rounded-2xl pro-stat p-4 text-white reveal-up reveal-delay-4 move-hover">
                            <div class="text-3xl font-black">Pro</div>
                            <div class="mt-1 text-sm text-rose-100">Style admin</div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-3xl border border-rose-300/30 bg-slate-950 p-6 text-rose-100 shadow-xl reveal-up reveal-delay-1 move-hover">
                    <p class="text-sm uppercase tracking-[0.25em] text-rose-200">Etat</p>
                    <h3 class="mt-3 text-2xl font-bold text-white">Connecte</h3>
                    <p class="mt-2 text-sm text-slate-200">{{ __("You're logged in!") }}</p>
                </div>
                <div class="rounded-3xl border border-rose-300/30 bg-gradient-to-br from-slate-950 to-rose-950 p-6 text-rose-100 shadow-xl reveal-up reveal-delay-2 move-hover">
                    <p class="text-sm uppercase tracking-[0.25em] text-rose-200">Theme</p>
                    <h3 class="mt-3 text-2xl font-bold text-white">Rose Gris Noir</h3>
                    <p class="mt-2 text-sm text-slate-200">Couleurs plus visibles et contraste plus fort.</p>
                </div>
                <div class="rounded-3xl border border-rose-300/30 bg-slate-950 p-6 text-rose-100 shadow-xl reveal-up reveal-delay-3 move-hover">
                    <p class="text-sm uppercase tracking-[0.25em] text-rose-200">Motion</p>
                    <h3 class="mt-3 text-2xl font-bold text-white">Smooth</h3>
                    <p class="mt-2 text-sm text-slate-200">Animation simple, propre et claire.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
