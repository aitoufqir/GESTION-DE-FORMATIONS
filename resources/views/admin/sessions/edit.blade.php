<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Modifier la session
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden border border-rose-300/20 bg-slate-900/80 shadow-xl sm:rounded-2xl">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.sessions.update', ['locale' => app()->getLocale(), 'session' => $session]) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Formation</label>
                            <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="training_id" required>
                                @foreach ($trainings as $training)
                                    <option value="{{ $training->id }}" @selected(old('training_id', $session->training_id) == $training->id)>
                                        {{ $training->title_fr }}
                                    </option>
                                @endforeach
                            </select>
                            @error('training_id') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Formateur</label>
                            <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="trainer_id" required>
                                @foreach ($trainers as $trainer)
                                    <option value="{{ $trainer->id }}" @selected(old('trainer_id', $session->trainer_id) == $trainer->id)>
                                        {{ $trainer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('trainer_id') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Date début</label>
                                <input type="date" class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="start_date" value="{{ old('start_date', $session->start_date->format('Y-m-d')) }}" required>
                                @error('start_date') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Date fin</label>
                                <input type="date" class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="end_date" value="{{ old('end_date', $session->end_date->format('Y-m-d')) }}" required>
                                @error('end_date') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Capacité</label>
                                <input type="number" class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="capacity" value="{{ old('capacity', $session->capacity) }}" required>
                                @error('capacity') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Mode</label>
                                <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="mode" required>
                                    @foreach ($modes as $mode)
                                        <option value="{{ $mode->value }}" @selected(old('mode', $session->mode->value) === $mode->value)>
                                            {{ ucfirst(str_replace('_', ' ', $mode->value)) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('mode') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Statut</label>
                                <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="status" required>
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected(old('status', $session->status->value) === $status->value)>
                                            {{ ucfirst($status->value) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Ville</label>
                                <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="city" value="{{ old('city', $session->city) }}">
                                @error('city') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-rose-200">Lien de réunion</label>
                                <input class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="meeting_link" value="{{ old('meeting_link', $session->meeting_link) }}">
                                @error('meeting_link') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <button class="rounded-xl px-5 py-3 font-semibold action-add" type="submit">
                                Mettre à jour
                            </button>
                            <a class="text-rose-200 hover:text-white" href="{{ route('admin.sessions.index', ['locale' => app()->getLocale()]) }}">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
