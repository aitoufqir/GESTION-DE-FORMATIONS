<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier la catégorie
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.categories.update', ['locale' => app()->getLocale(), 'category' => $category]) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block mb-1">Nom (FR)</label>
                            <input class="w-full border rounded px-3 py-2" name="name_fr" value="{{ old('name_fr', $category->name_fr) }}" required>
                            @error('name_fr') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Nom (EN)</label>
                            <input class="w-full border rounded px-3 py-2" name="name_en" value="{{ old('name_en', $category->name_en) }}" required>
                            @error('name_en') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="flex items-center gap-3">
                            <button class="px-4 py-2 bg-indigo-600 text-white rounded" type="submit">
                                Mettre à jour
                            </button>
                            <a class="text-gray-600" href="{{ route('admin.categories.index', ['locale' => app()->getLocale()]) }}">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
