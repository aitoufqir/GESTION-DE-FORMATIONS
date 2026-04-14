<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Session;
use App\Models\User;
use App\Enums\EnrollmentStatus;
use App\Mail\EnrollmentCancelled;
use App\Mail\EnrollmentConfirmed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view enrollments')->only(['index']);
        $this->middleware('permission:create enrollments')->only(['create', 'store']);
        $this->middleware('permission:edit enrollments')->only(['edit', 'update']);
        $this->middleware('permission:delete enrollments')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $enrollments = Enrollment::query()
            ->with(['user', 'session.training'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.enrollments.index', compact('enrollments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $participants = User::role('Participant')->orderBy('name')->get();
        $sessions = Session::query()->with('training')->orderByDesc('start_date')->get();
        $statuses = EnrollmentStatus::cases();

        return view('admin.enrollments.create', compact('participants', 'sessions', 'statuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'session_id' => ['required', 'exists:sessions,id'],
            'status' => ['required', 'in:pending,confirmed,cancelled'],
            'note' => ['nullable', 'string'],
        ]);

        $data['reference'] = Str::upper(Str::random(10));

        if ($data['status'] === EnrollmentStatus::Confirmed->value) {
            $data['confirmed_at'] = now();
            $data['cancelled_at'] = null;
        }
        if ($data['status'] === EnrollmentStatus::Cancelled->value) {
            $data['cancelled_at'] = now();
            $data['confirmed_at'] = null;
        }

        $enrollment = Enrollment::create($data);

        if ($data['status'] === EnrollmentStatus::Confirmed->value) {
            Mail::to($enrollment->user->email)->send(new EnrollmentConfirmed($enrollment));
        }
        if ($data['status'] === EnrollmentStatus::Cancelled->value) {
            Mail::to($enrollment->user->email)->send(new EnrollmentCancelled($enrollment));
        }

        return redirect()
            ->route('admin.enrollments.index', ['locale' => app()->getLocale()])
            ->with('status', 'Inscription créée.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Enrollment $enrollment): View
    {
        $participants = User::role('Participant')->orderBy('name')->get();
        $sessions = Session::query()->with('training')->orderByDesc('start_date')->get();
        $statuses = EnrollmentStatus::cases();

        return view('admin.enrollments.edit', compact('enrollment', 'participants', 'sessions', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'session_id' => ['required', 'exists:sessions,id'],
            'status' => ['required', 'in:pending,confirmed,cancelled'],
            'note' => ['nullable', 'string'],
        ]);

        $data['confirmed_at'] = $enrollment->confirmed_at;
        $data['cancelled_at'] = $enrollment->cancelled_at;

        if ($data['status'] === EnrollmentStatus::Confirmed->value) {
            $data['confirmed_at'] = now();
            $data['cancelled_at'] = null;
        }
        if ($data['status'] === EnrollmentStatus::Cancelled->value) {
            $data['cancelled_at'] = now();
            $data['confirmed_at'] = null;
        }

        $enrollment->update($data);

        if ($data['status'] === EnrollmentStatus::Confirmed->value) {
            Mail::to($enrollment->user->email)->send(new EnrollmentConfirmed($enrollment));
        }
        if ($data['status'] === EnrollmentStatus::Cancelled->value) {
            Mail::to($enrollment->user->email)->send(new EnrollmentCancelled($enrollment));
        }

        return redirect()
            ->route('admin.enrollments.index', ['locale' => app()->getLocale()])
            ->with('status', 'Inscription mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->delete();

        return redirect()
            ->route('admin.enrollments.index', ['locale' => app()->getLocale()])
            ->with('status', 'Inscription supprimée.');
    }
}
