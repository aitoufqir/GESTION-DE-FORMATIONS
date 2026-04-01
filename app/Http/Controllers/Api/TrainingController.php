<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TrainingResource;
use App\Models\Training;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $trainings = Training::query()
            ->where('status', 'published')
            ->with('category')
            ->orderByDesc('published_at')
            ->paginate(10);

        return TrainingResource::collection($trainings);
    }

    public function show(string $slug): TrainingResource
    {
        $training = Training::query()
            ->where('status', 'published')
            ->where(function ($query) use ($slug) {
                $query->where('slug_fr', $slug)->orWhere('slug_en', $slug);
            })
            ->with('category')
            ->firstOrFail();

        return new TrainingResource($training);
    }
}
