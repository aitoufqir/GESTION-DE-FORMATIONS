<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier la session
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.sessions.update', ['locale' => app()->getLocale(), 'session' => $session]) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block mb-1">Formation</label>
                            <select class="w-full border rounded px-3 py-2" name="training_id" required>
                                @foreach ($trainings as $training)
                                    <option value="{{ $training->id }}" @selected(old('training_id', $session->training_id) == $training->id)>
                                        {{ $training->title_fr }}
                                    </option>
                                @endforeach
                            </select>
                            @error('training_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Formateur</label>
                            <select class="w-full border rounded px-3 py-2" name="trainer_id" required>
                                @foreach ($trainers as $trainer)
                                    <option value="{{ $trainer->id }}" @selected(old('trainer_id', $session->trainer_id) == $trainer->id)>
                                        {{ $trainer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('trainer_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block mb-1">Date début</label>
                                <input type="date" class="w-full border rounded px-3 py-2" name="start_date" value="{{ old('start_date', $session->start_date->format('Y-m-d')) }}" required>
                                @error('start_date') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">Date fin</label>
                                <input type="date" class="w-full border rounded px-3 py-2" name="end_date" value="{{ old('end_date', $session->end_date->format('Y-m-d')) }}" required>
                                @error('end_date') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                            <div>
                                <label class="block mb-1">Capacité</label>
                                <input type="number" class="w-full border rounded px-3 py-2" name="capacity" value="{{ old('capacity', $session->capacity) }}" required>
                                @error('capacity') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">Mode</label>
                                <select class="w-full border rounded px-3 py-2" name="mode" required>
                                    @foreach ($modes as $mode)
                                        <option value="{{ $mode->value }}" @selected(old('mode', $session->mode->value) === $mode->value)>
                                            {{ ucfirst(str_replace('_', ' ', $mode->value)) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('mode') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">Statut</label>
                                <select class="w-full border rounded px-3 py-2" name="status" required>
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected(old('status', $session->status->value) === $status->value)>
                                            {{ ucfirst($status->value) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block mb-1">Ville</label>
                                <input class="w-full border rounded px-3 py-2" name="city" value="{{ old('city', $session->city) }}">
                                @error('city') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block mb-1">Lien de réunion</label>
                                <input class="w-full border rounded px-3 py-2" name="meeting_link" value="{{ old('meeting_link', $session->meeting_link) }}">
                                @error('meeting_link') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <button class="px-4 py-2 bg-indigo-600 text-white rounded" type="submit">
                                Mettre à jour
                            </button>
                            <a class="text-gray-600" href="{{ route('admin.sessions.index', ['locale' => app()->getLocale()]) }}">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
