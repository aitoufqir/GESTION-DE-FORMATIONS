<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrainingResource extends JsonResource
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
            'category' => new CategoryResource($this->whenLoaded('category')),
            'title_fr' => $this->title_fr,
            'title_en' => $this->title_en,
            'slug_fr' => $this->slug_fr,
            'slug_en' => $this->slug_en,
            'short_description_fr' => $this->short_description_fr,
            'short_description_en' => $this->short_description_en,
            'description_fr' => $this->description_fr,
            'description_en' => $this->description_en,
            'image_path' => $this->image_path,
            'price' => $this->price,
            'duration_hours' => $this->duration_hours,
            'level' => $this->level,
            'status' => $this->status->value,
            'published_at' => optional($this->published_at)->toIso8601String(),
            'seo_title_fr' => $this->seo_title_fr,
            'seo_title_en' => $this->seo_title_en,
            'meta_description_fr' => $this->meta_description_fr,
            'meta_description_en' => $this->meta_description_en,
        ];
    }
}
