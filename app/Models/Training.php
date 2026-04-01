<?php

namespace App\Models;

use App\Enums\TrainingStatus;
use App\Traits\HasSeo;
use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Training extends Model
{
    use HasFactory;
    use HasSlug;
    use HasSeo;

    protected $fillable = [
        'category_id',
        'title_fr',
        'title_en',
        'slug_fr',
        'slug_en',
        'short_description_fr',
        'short_description_en',
        'description_fr',
        'description_en',
        'image_path',
        'price',
        'duration_hours',
        'level',
        'status',
        'published_at',
        'seo_title_fr',
        'seo_title_en',
        'meta_description_fr',
        'meta_description_en',
    ];

    protected $casts = [
        'status' => TrainingStatus::class,
        'published_at' => 'datetime',
        'price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }
}
