<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Inscriptions
            </h2>
            <a href="{{ route('admin.enrollments.create', ['locale' => app()->getLocale()]) }}" class="px-4 py-2 bg-indigo-600 text-white rounded">
                Ajouter
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2">Référence</th>
                                <th>Participant</th>
                                <th>Formation</th>
                                <th>Session</th>
                                <th>Statut</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($enrollments as $enrollment)
                                <tr class="border-b">
                                    <td class="py-2">{{ $enrollment->reference }}</td>
                                    <td>{{ $enrollment->user?->name }}</td>
                                    <td>{{ $enrollment->session?->training?->title_fr }}</td>
                                    <td>{{ $enrollment->session?->start_date?->format('Y-m-d') }}</td>
                                    <td>{!! status_badge($enrollment->status->value) !!}</td>
                                    <td class="text-right space-x-2">
                                        <a class="text-indigo-600" href="{{ route('admin.enrollments.edit', ['locale' => app()->getLocale(), 'enrollment' => $enrollment]) }}">
                                            Modifier
                                        </a>
                                        <form class="inline" method="POST" action="{{ route('admin.enrollments.destroy', ['locale' => app()->getLocale(), 'enrollment' => $enrollment]) }}" onsubmit="return confirm('Supprimer cette inscription ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600" type="submit">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $enrollments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
