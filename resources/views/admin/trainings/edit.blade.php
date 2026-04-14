<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Modifier la formation
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden border border-rose-300/20 bg-slate-900/80 shadow-xl sm:rounded-2xl">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.trainings.update', ['locale' => app()->getLocale(), 'training' => $training]) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Catégorie</label>
                            <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="category_id" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $training->category_id) == $category->id)>
                                        {{ $category->name_fr }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Titre (FR)</label>
                                <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="title_fr" value="{{ old('title_fr', $training->title_fr) }}" required>
                                @error('title_fr') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Titre (EN)</label>
                                <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="title_en" value="{{ old('title_en', $training->title_en) }}" required>
                                @error('title_en') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Description courte (FR)</label>
                                <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="short_description_fr" value="{{ old('short_description_fr', $training->short_description_fr) }}" required>
                                @error('short_description_fr') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Description courte (EN)</label>
                                <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="short_description_en" value="{{ old('short_description_en', $training->short_description_en) }}" required>
                                @error('short_description_en') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Description complète (FR)</label>
                                <textarea class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="description_fr" rows="4" required>{{ old('description_fr', $training->description_fr) }}</textarea>
                                @error('description_fr') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Description complète (EN)</label>
                                <textarea class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="description_en" rows="4" required>{{ old('description_en', $training->description_en) }}</textarea>
                                @error('description_en') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Prix</label>
                                <input type="number" step="0.01" class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="price" value="{{ old('price', $training->price) }}" required>
                                @error('price') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Durée (heures)</label>
                                <input type="number" class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="duration_hours" value="{{ old('duration_hours', $training->duration_hours) }}" required>
                                @error('duration_hours') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Niveau</label>
                                <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="level" value="{{ old('level', $training->level) }}" required>
                                @error('level') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Statut</label>
                                <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="status" required>
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected(old('status', $training->status->value) === $status->value)>
                                            {{ ucfirst($status->value) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Date publication</label>
                                <input type="datetime-local" class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="published_at" value="{{ old('published_at', optional($training->published_at)->format('Y-m-d\\TH:i')) }}">
                                @error('published_at') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">SEO Title (FR)</label>
                                <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="seo_title_fr" value="{{ old('seo_title_fr', $training->seo_title_fr) }}">
                                @error('seo_title_fr') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">SEO Title (EN)</label>
                                <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="seo_title_en" value="{{ old('seo_title_en', $training->seo_title_en) }}">
                                @error('seo_title_en') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Meta description (FR)</label>
                                <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="meta_description_fr" value="{{ old('meta_description_fr', $training->meta_description_fr) }}">
                                @error('meta_description_fr') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Meta description (EN)</label>
                                <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="meta_description_en" value="{{ old('meta_description_en', $training->meta_description_en) }}">
                                @error('meta_description_en') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <button class="rounded-xl px-5 py-3 font-semibold action-add" type="submit">
                                Mettre à jour
                            </button>
                            <a class="text-rose-200 hover:text-white" href="{{ route('admin.trainings.index', ['locale' => app()->getLocale()]) }}">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
