<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Formations
            </h2>
            <a href="{{ route('admin.trainings.create', ['locale' => app()->getLocale()]) }}" class="px-4 py-2 bg-indigo-600 text-white rounded">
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
                                <th class="py-2">Titre (FR)</th>
                                <th>Catégorie</th>
                                <th>Statut</th>
                                <th>Prix</th>
                                <th>Durée</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($trainings as $training)
                                <tr class="border-b">
                                    <td class="py-2">{{ $training->title_fr }}</td>
                                    <td>{{ $training->category?->name_fr }}</td>
                                    <td>{!! status_badge($training->status->value) !!}</td>
                                    <td>{{ format_price($training->price) }}</td>
                                    <td>{{ $training->duration_hours }}h</td>
                                    <td class="text-right space-x-2">
                                        <a class="text-indigo-600" href="{{ route('admin.trainings.edit', ['locale' => app()->getLocale(), 'training' => $training]) }}">
                                            Modifier
                                        </a>
                                        <form class="inline" method="POST" action="{{ route('admin.trainings.destroy', ['locale' => app()->getLocale(), 'training' => $training]) }}" onsubmit="return confirm('Supprimer cette formation ?')">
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
                        {{ $trainings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
