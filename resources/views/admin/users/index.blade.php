<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between reveal-down">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Users') }}
            </h2>
            <a href="{{ route('admin.users.create', ['locale' => app()->getLocale()]) }}" class="rounded-xl px-5 py-3 font-semibold action-add btn-glow move-hover">
                {{ __('Add User') }}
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

            <div class="overflow-hidden border border-rose-300/20 bg-slate-900/80 shadow-xl sm:rounded-2xl wow-pop">
                <div class="p-6 text-slate-100 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2">Nom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Langue</th>
                                <th>Statut</th>
                                <th>Rôles</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr class="border-b move-hover">
                                    <td class="py-2">{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td>{{ strtoupper($user->language) }}</td>
                                    <td>{{ $user->status->value }}</td>
                                    <td>{{ $user->roles->pluck('name')->join(', ') }}</td>
                                    <td class="text-right space-x-2">
                                        <a class="move-x inline-block rounded-lg px-3 py-2 text-sm font-semibold action-edit" href="{{ route('admin.users.edit', ['locale' => app()->getLocale(), 'user' => $user]) }}">
                                            Modifier
                                        </a>
                                        <form class="inline" method="POST" action="{{ route('admin.users.destroy', ['locale' => app()->getLocale(), 'user' => $user]) }}" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg px-3 py-2 text-sm font-semibold action-delete move-x" type="submit">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
