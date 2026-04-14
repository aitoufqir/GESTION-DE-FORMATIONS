<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Modifier la catégorie
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden border border-rose-300/20 bg-slate-900/80 shadow-xl sm:rounded-2xl">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.categories.update', ['locale' => app()->getLocale(), 'category' => $category]) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Nom (FR)</label>
                            <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="name_fr" value="{{ old('name_fr', $category->name_fr) }}" required>
                            @error('name_fr') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Nom (EN)</label>
                            <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="name_en" value="{{ old('name_en', $category->name_en) }}" required>
                            @error('name_en') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="flex items-center gap-3">
                            <button class="rounded-xl px-5 py-3 font-semibold action-add" type="submit">
                                Mettre à jour
                            </button>
                            <a class="text-rose-200 hover:text-white" href="{{ route('admin.categories.index', ['locale' => app()->getLocale()]) }}">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
