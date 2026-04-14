<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-white leading-tight">
                Sessions
            </h2>
            <a href="{{ route('admin.sessions.create', ['locale' => app()->getLocale()]) }}" class="rounded-xl px-5 py-3 font-semibold action-add">
                Ajouter
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-xl border border-emerald-300/20 bg-emerald-500/10 p-3 text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden border border-rose-300/20 bg-slate-900/80 shadow-xl sm:rounded-2xl">
                <div class="p-6 text-slate-100 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2">Formation</th>
                                <th>Formateur</th>
                                <th>Dates</th>
                                <th>Mode</th>
                                <th>Capacité</th>
                                <th>Statut</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sessions as $session)
                                <tr class="border-b">
                                    <td class="py-2">{{ $session->training?->title_fr }}</td>
                                    <td>{{ $session->trainer?->name }}</td>
                                    <td>{{ $session->start_date->format('Y-m-d') }} → {{ $session->end_date->format('Y-m-d') }}</td>
                                    <td>{{ $session->mode->value }}</td>
                                    <td>{{ $session->capacity }}</td>
                                    <td>{!! status_badge($session->status->value) !!}</td>
                                    <td class="text-right space-x-2">
                                        <a class="move-x inline-block rounded-lg px-3 py-2 text-sm font-semibold action-edit" href="{{ route('admin.sessions.edit', ['locale' => app()->getLocale(), 'session' => $session]) }}">
                                            Modifier
                                        </a>
                                        <form class="inline" method="POST" action="{{ route('admin.sessions.destroy', ['locale' => app()->getLocale(), 'session' => $session]) }}" onsubmit="return confirm('Supprimer cette session ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg px-3 py-2 text-sm font-semibold action-delete" type="submit">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $sessions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
