<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight reveal-right">
            Ajouter un utilisateur
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden border border-rose-300/20 bg-slate-900/80 shadow-xl sm:rounded-2xl wow-pop">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.users.store', ['locale' => app()->getLocale()]) }}" class="reveal-up">
                        @csrf

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Nom complet</label>
                            <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="name" value="{{ old('name') }}" required>
                            @error('name') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Email</label>
                            <input type="email" class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="email" value="{{ old('email') }}" required>
                            @error('email') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Téléphone</label>
                            <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="phone" value="{{ old('phone') }}">
                            @error('phone') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Langue</label>
                            <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="language" required>
                                <option value="fr" @selected(old('language') === 'fr')>Français</option>
                                <option value="en" @selected(old('language') === 'en')>English</option>
                            </select>
                            @error('language') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Statut</label>
                            <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="status" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status') === $status->value)>
                                        {{ ucfirst($status->value) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Rôles</label>
                            <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="roles[]" multiple required>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}" @selected(collect(old('roles'))->contains($role->name))>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('roles') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Mot de passe</label>
                            <input type="password" class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="password" required>
                            @error('password') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Confirmation</label>
                            <input type="password" class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="password_confirmation" required>
                        </div>

                        <div class="flex items-center gap-3">
                            <button class="rounded-xl px-5 py-3 font-semibold action-add btn-glow move-hover" type="submit">
                                Enregistrer
                            </button>
                            <a class="text-rose-200 hover:text-white" href="{{ route('admin.users.index', ['locale' => app()->getLocale()]) }}">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
