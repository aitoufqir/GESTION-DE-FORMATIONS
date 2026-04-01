<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier la formation
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.trainings.update', ['locale' => app()->getLocale(), 'training' => $training]) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block mb-1">Catégorie</label>
                            <select class="w-full border rounded px-3 py-2" name="category_id" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $training->category_id) == $category->id)>
                                        {{ $category->name_fr }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block mb-1">Titre (FR)</label>
                                <input class="w-full border rounded px-3 py-2" name="title_fr" value="{{ old('title_fr', $training->title_fr) }}" required>
                                @error('title_fr') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">Titre (EN)</label>
                                <input class="w-full border rounded px-3 py-2" name="title_en" value="{{ old('title_en', $training->title_en) }}" required>
                                @error('title_en') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block mb-1">Description courte (FR)</label>
                                <input class="w-full border rounded px-3 py-2" name="short_description_fr" value="{{ old('short_description_fr', $training->short_description_fr) }}" required>
                                @error('short_description_fr') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">Description courte (EN)</label>
                                <input class="w-full border rounded px-3 py-2" name="short_description_en" value="{{ old('short_description_en', $training->short_description_en) }}" required>
                                @error('short_description_en') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block mb-1">Description complète (FR)</label>
                                <textarea class="w-full border rounded px-3 py-2" name="description_fr" rows="4" required>{{ old('description_fr', $training->description_fr) }}</textarea>
                                @error('description_fr') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">Description complète (EN)</label>
                                <textarea class="w-full border rounded px-3 py-2" name="description_en" rows="4" required>{{ old('description_en', $training->description_en) }}</textarea>
                                @error('description_en') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                            <div>
                                <label class="block mb-1">Prix</label>
                                <input type="number" step="0.01" class="w-full border rounded px-3 py-2" name="price" value="{{ old('price', $training->price) }}" required>
                                @error('price') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">Durée (heures)</label>
                                <input type="number" class="w-full border rounded px-3 py-2" name="duration_hours" value="{{ old('duration_hours', $training->duration_hours) }}" required>
                                @error('duration_hours') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">Niveau</label>
                                <input class="w-full border rounded px-3 py-2" name="level" value="{{ old('level', $training->level) }}" required>
                                @error('level') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block mb-1">Statut</label>
                                <select class="w-full border rounded px-3 py-2" name="status" required>
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected(old('status', $training->status->value) === $status->value)>
                                            {{ ucfirst($status->value) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">Date publication</label>
                                <input type="datetime-local" class="w-full border rounded px-3 py-2" name="published_at" value="{{ old('published_at', optional($training->published_at)->format('Y-m-d\\TH:i')) }}">
                                @error('published_at') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block mb-1">SEO Title (FR)</label>
                                <input class="w-full border rounded px-3 py-2" name="seo_title_fr" value="{{ old('seo_title_fr', $training->seo_title_fr) }}">
                                @error('seo_title_fr') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">SEO Title (EN)</label>
                                <input class="w-full border rounded px-3 py-2" name="seo_title_en" value="{{ old('seo_title_en', $training->seo_title_en) }}">
                                @error('seo_title_en') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block mb-1">Meta description (FR)</label>
                                <input class="w-full border rounded px-3 py-2" name="meta_description_fr" value="{{ old('meta_description_fr', $training->meta_description_fr) }}">
                                @error('meta_description_fr') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">Meta description (EN)</label>
                                <input class="w-full border rounded px-3 py-2" name="meta_description_en" value="{{ old('meta_description_en', $training->meta_description_en) }}">
                                @error('meta_description_en') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <button class="px-4 py-2 bg-indigo-600 text-white rounded" type="submit">
                                Mettre à jour
                            </button>
                            <a class="text-gray-600" href="{{ route('admin.trainings.index', ['locale' => app()->getLocale()]) }}">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
