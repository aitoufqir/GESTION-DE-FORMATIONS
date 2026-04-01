<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajouter un utilisateur
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.users.store', ['locale' => app()->getLocale()]) }}">
                        @csrf

                        <div class="mb-4">
                            <label class="block mb-1">Nom complet</label>
                            <input class="w-full border rounded px-3 py-2" name="name" value="{{ old('name') }}" required>
                            @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Email</label>
                            <input type="email" class="w-full border rounded px-3 py-2" name="email" value="{{ old('email') }}" required>
                            @error('email') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Téléphone</label>
                            <input class="w-full border rounded px-3 py-2" name="phone" value="{{ old('phone') }}">
                            @error('phone') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Langue</label>
                            <select class="w-full border rounded px-3 py-2" name="language" required>
                                <option value="fr" @selected(old('language') === 'fr')>Français</option>
                                <option value="en" @selected(old('language') === 'en')>English</option>
                            </select>
                            @error('language') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Statut</label>
                            <select class="w-full border rounded px-3 py-2" name="status" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status') === $status->value)>
                                        {{ ucfirst($status->value) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Rôles</label>
                            <select class="w-full border rounded px-3 py-2" name="roles[]" multiple required>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}" @selected(collect(old('roles'))->contains($role->name))>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('roles') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Mot de passe</label>
                            <input type="password" class="w-full border rounded px-3 py-2" name="password" required>
                            @error('password') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Confirmation</label>
                            <input type="password" class="w-full border rounded px-3 py-2" name="password_confirmation" required>
                        </div>

                        <div class="flex items-center gap-3">
                            <button class="px-4 py-2 bg-indigo-600 text-white rounded" type="submit">
                                Enregistrer
                            </button>
                            <a class="text-gray-600" href="{{ route('admin.users.index', ['locale' => app()->getLocale()]) }}">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
