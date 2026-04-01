<?php

namespace App\Http\Controllers\Api;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\EnrollmentResource;
use App\Models\Enrollment;
use App\Models\Session;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class EnrollmentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $enrollments = Enrollment::query()
            ->where('user_id', $request->user()->id)
            ->with(['session.training'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return EnrollmentResource::collection($enrollments);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'session_id' => ['required', 'exists:sessions,id'],
            'note' => ['nullable', 'string'],
        ]);

        $exists = Enrollment::query()
            ->where('user_id', $request->user()->id)
            ->where('session_id', $data['session_id'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'You are already enrolled in this session.'], 422);
        }

        $enrollment = Enrollment::create([
            'user_id' => $request->user()->id,
            'session_id' => $data['session_id'],
            'note' => $data['note'] ?? null,
            'reference' => Str::upper(Str::random(10)),
            'status' => EnrollmentStatus::Pending->value,
        ]);

        return response()->json([
            'message' => 'Enrollment created.',
            'enrollment' => new EnrollmentResource($enrollment->load('session.training')),
        ], 201);
    }
}
