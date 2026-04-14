<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Modifier l'inscription
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden border border-rose-300/20 bg-slate-900/80 shadow-xl sm:rounded-2xl">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.enrollments.update', ['locale' => app()->getLocale(), 'enrollment' => $enrollment]) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Participant</label>
                            <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="user_id" required>
                                @foreach ($participants as $participant)
                                    <option value="{{ $participant->id }}" @selected(old('user_id', $enrollment->user_id) == $participant->id)>
                                        {{ $participant->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Session</label>
                            <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="session_id" required>
                                @foreach ($sessions as $session)
                                    <option value="{{ $session->id }}" @selected(old('session_id', $enrollment->session_id) == $session->id)>
                                        {{ $session->training?->title_fr }} ({{ $session->start_date->format('Y-m-d') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('session_id') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Statut</label>
                            <select class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="status" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $enrollment->status->value) === $status->value)>
                                        {{ ucfirst($status->value) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="mb-1 block text-sm font-medium text-rose-200">Note</label>
                            <textarea class="w-full rounded-xl border border-rose-300/20 bg-slate-950/70 px-3 py-2 text-slate-100 input-anim" name="note" rows="3">{{ old('note', $enrollment->note) }}</textarea>
                            @error('note') <div class="rounded-lg px-3 py-2 text-sm font-semibold action-delete text-sm">{{ $message }}</div> @enderror
                        </div>

                        <div class="flex items-center gap-3">
                            <button class="rounded-xl px-5 py-3 font-semibold action-add" type="submit">
                                Mettre à jour
                            </button>
                            <a class="text-rose-200 hover:text-white" href="{{ route('admin.enrollments.index', ['locale' => app()->getLocale()]) }}">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
