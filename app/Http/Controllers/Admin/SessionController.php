<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Session;
use App\Models\Training;
use App\Models\User;
use App\Enums\SessionMode;
use App\Enums\SessionStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view sessions')->only(['index']);
        $this->middleware('permission:create sessions')->only(['create', 'store']);
        $this->middleware('permission:edit sessions')->only(['edit', 'update']);
        $this->middleware('permission:delete sessions')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $sessions = Session::query()
            ->with(['training', 'trainer'])
            ->orderByDesc('start_date')
            ->paginate(15);

        return view('admin.sessions.index', compact('sessions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $trainings = Training::query()->orderBy('title_fr')->get();
        $trainers = User::role('Formateur')->orderBy('name')->get();
        $modes = SessionMode::cases();
        $statuses = SessionStatus::cases();

        return view('admin.sessions.create', compact('trainings', 'trainers', 'modes', 'statuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'training_id' => ['required', 'exists:trainings,id'],
            'trainer_id' => ['required', 'exists:users,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'capacity' => ['required', 'integer', 'min:1'],
            'mode' => ['required', 'in:in_person,online,hybrid'],
            'city' => ['nullable', 'string', 'max:255'],
            'meeting_link' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,open,closed'],
        ]);

        Session::create($data);

        return redirect()
            ->route('admin.sessions.index', ['locale' => app()->getLocale()])
            ->with('status', 'Session créée.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Session $session): View
    {
        $trainings = Training::query()->orderBy('title_fr')->get();
        $trainers = User::role('Formateur')->orderBy('name')->get();
        $modes = SessionMode::cases();
        $statuses = SessionStatus::cases();

        return view('admin.sessions.edit', compact('session', 'trainings', 'trainers', 'modes', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Session $session): RedirectResponse
    {
        $data = $request->validate([
            'training_id' => ['required', 'exists:trainings,id'],
            'trainer_id' => ['required', 'exists:users,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'capacity' => ['required', 'integer', 'min:1'],
            'mode' => ['required', 'in:in_person,online,hybrid'],
            'city' => ['nullable', 'string', 'max:255'],
            'meeting_link' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,open,closed'],
        ]);

        $session->update($data);

        return redirect()
            ->route('admin.sessions.index', ['locale' => app()->getLocale()])
            ->with('status', 'Session mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Session $session): RedirectResponse
    {
        $session->delete();

        return redirect()
            ->route('admin.sessions.index', ['locale' => app()->getLocale()])
            ->with('status', 'Session supprimée.');
    }
}
