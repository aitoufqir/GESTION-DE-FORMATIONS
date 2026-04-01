<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'status' => $this->status->value,
            'note' => $this->note,
            'confirmed_at' => optional($this->confirmed_at)->toIso8601String(),
            'cancelled_at' => optional($this->cancelled_at)->toIso8601String(),
            'session' => [
                'id' => $this->session?->id,
                'start_date' => optional($this->session?->start_date)->toDateString(),
                'end_date' => optional($this->session?->end_date)->toDateString(),
                'mode' => $this->session?->mode?->value,
                'status' => $this->session?->status?->value,
                'training' => [
                    'id' => $this->session?->training?->id,
                    'title_fr' => $this->session?->training?->title_fr,
                    'title_en' => $this->session?->training?->title_en,
                    'slug_fr' => $this->session?->training?->slug_fr,
                    'slug_en' => $this->session?->training?->slug_en,
                ],
            ],
        ];
    }
}
