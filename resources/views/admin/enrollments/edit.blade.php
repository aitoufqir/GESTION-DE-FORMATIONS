<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier l'inscription
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.enrollments.update', ['locale' => app()->getLocale(), 'enrollment' => $enrollment]) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block mb-1">Participant</label>
                            <select class="w-full border rounded px-3 py-2" name="user_id" required>
                                @foreach ($participants as $participant)
                                    <option value="{{ $participant->id }}" @selected(old('user_id', $enrollment->user_id) == $participant->id)>
                                        {{ $participant->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Session</label>
                            <select class="w-full border rounded px-3 py-2" name="session_id" required>
                                @foreach ($sessions as $session)
                                    <option value="{{ $session->id }}" @selected(old('session_id', $enrollment->session_id) == $session->id)>
                                        {{ $session->training?->title_fr }} ({{ $session->start_date->format('Y-m-d') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('session_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Statut</label>
                            <select class="w-full border rounded px-3 py-2" name="status" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $enrollment->status->value) === $status->value)>
                                        {{ ucfirst($status->value) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1">Note</label>
                            <textarea class="w-full border rounded px-3 py-2" name="note" rows="3">{{ old('note', $enrollment->note) }}</textarea>
                            @error('note') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="flex items-center gap-3">
                            <button class="px-4 py-2 bg-indigo-600 text-white rounded" type="submit">
                                Mettre à jour
                            </button>
                            <a class="text-gray-600" href="{{ route('admin.enrollments.index', ['locale' => app()->getLocale()]) }}">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
