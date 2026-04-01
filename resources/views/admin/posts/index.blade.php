<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Blog
            </h2>
            <a href="{{ route('admin.posts.create', ['locale' => app()->getLocale()]) }}" class="px-4 py-2 bg-indigo-600 text-white rounded">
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
                                <th>Auteur</th>
                                <th>Statut</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($posts as $post)
                                <tr class="border-b">
                                    <td class="py-2">{{ $post->title_fr }}</td>
                                    <td>{{ $post->category?->name_fr }}</td>
                                    <td>{{ $post->author?->name }}</td>
                                    <td>{!! status_badge($post->status->value) !!}</td>
                                    <td class="text-right space-x-2">
                                        <a class="text-indigo-600" href="{{ route('admin.posts.edit', ['locale' => app()->getLocale(), 'post' => $post]) }}">
                                            Modifier
                                        </a>
                                        <form class="inline" method="POST" action="{{ route('admin.posts.destroy', ['locale' => app()->getLocale(), 'post' => $post]) }}" onsubmit="return confirm('Supprimer cet article ?')">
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
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
