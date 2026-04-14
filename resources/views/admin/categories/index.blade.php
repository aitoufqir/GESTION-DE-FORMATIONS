<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between reveal-down">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Categories') }}
            </h2>
            <a href="{{ route('admin.categories.create', ['locale' => app()->getLocale()]) }}" class="rounded-xl px-5 py-3 font-semibold action-add btn-glow move-hover">
                {{ __('Add Category') }}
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
                                <th class="py-2">Nom (FR)</th>
                                <th>Nom (EN)</th>
                                <th>Slug (FR)</th>
                                <th>Slug (EN)</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr class="border-b move-hover">
                                    <td class="py-2">{{ $category->name_fr }}</td>
                                    <td>{{ $category->name_en }}</td>
                                    <td>{{ $category->slug_fr }}</td>
                                    <td>{{ $category->slug_en }}</td>
                                    <td class="text-right space-x-2">
                                        <a class="move-x inline-block rounded-lg px-3 py-2 text-sm font-semibold action-edit" href="{{ route('admin.categories.edit', ['locale' => app()->getLocale(), 'category' => $category]) }}">
                                            Modifier
                                        </a>
                                        <form class="inline" method="POST" action="{{ route('admin.categories.destroy', ['locale' => app()->getLocale(), 'category' => $category]) }}" onsubmit="return confirm('Supprimer cette catégorie ?')">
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
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
