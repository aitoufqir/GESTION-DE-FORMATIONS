<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between reveal-down">
            <h2 class="font-semibold text-xl text-white leading-tight">
                Formations
            </h2>
            <a href="{{ route('admin.trainings.create', ['locale' => app()->getLocale()]) }}" class="rounded-xl px-5 py-3 font-semibold action-add btn-glow move-hover">
                Ajouter
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-xl border border-emerald-300/20 bg-emerald-500/10 p-3 text-emerald-200 reveal-up">
                    {{ session('status') }}
                </div>
            @endif

            <form method="GET" action="{{ route('admin.trainings.index', ['locale' => app()->getLocale()]) }}" class="mb-4 rounded-2xl border border-slate-700/70 bg-slate-900/80 p-4 reveal-up">
                <div class="flex flex-col gap-3 md:flex-row">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-slate-100 placeholder:text-slate-400 focus:border-cyan-300 focus:outline-none"
                        placeholder="Rechercher par titre, catégorie ou niveau..."
                    >
                    <div class="flex gap-3">
                        <button type="submit" class="rounded-xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">
                            Rechercher
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('admin.trainings.index', ['locale' => app()->getLocale()]) }}" class="rounded-xl border border-slate-600 px-5 py-3 font-semibold text-slate-100 transition hover:border-slate-400">
                                Réinitialiser
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="overflow-hidden border border-rose-300/20 bg-slate-900/80 shadow-xl sm:rounded-2xl wow-pop">
                <div class="p-6 text-slate-100 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2">Titre (FR)</th>
                                <th>Catégorie</th>
                                <th>Statut</th>
                                <th>Prix</th>
                                <th>Durée</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($trainings as $training)
                                <tr class="border-b move-hover">
                                    <td class="py-2">{{ $training->title_fr }}</td>
                                    <td>{{ $training->category?->name_fr }}</td>
                                    <td>{!! status_badge($training->status->value) !!}</td>
                                    <td>{{ format_price($training->price) }}</td>
                                    <td>{{ $training->duration_hours }}h</td>
                                    <td class="text-right space-x-2">
                                        <a class="move-x inline-block rounded-lg px-3 py-2 text-sm font-semibold action-edit" href="{{ route('admin.trainings.edit', ['locale' => app()->getLocale(), 'training' => $training]) }}">
                                            Modifier
                                        </a>
                                        <form class="inline" method="POST" action="{{ route('admin.trainings.destroy', ['locale' => app()->getLocale(), 'training' => $training]) }}" onsubmit="return confirm('Supprimer cette formation ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg px-3 py-2 text-sm font-semibold action-delete move-x" type="submit">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-slate-300">
                                        {{ $search !== '' ? 'Aucune formation ne correspond a votre recherche.' : 'Aucune formation disponible.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $trainings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
