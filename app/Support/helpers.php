<?php

use Illuminate\Support\Str;

if (!function_exists('active_locale')) {
    function active_locale(): string
    {
        return app()->getLocale();
    }
}

if (!function_exists('format_price')) {
    function format_price(float|int|string $value): string
    {
        return number_format((float) $value, 2, '.', ' ') . ' MAD';
    }
}

if (!function_exists('seo_title')) {
    function seo_title(string $fallback, ?string $seoTitle = null): string
    {
        return $seoTitle ?: $fallback;
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $colors = [
            'draft' => 'bg-gray-200 text-gray-800',
            'published' => 'bg-green-200 text-green-800',
            'archived' => 'bg-yellow-200 text-yellow-800',
            'pending' => 'bg-yellow-200 text-yellow-800',
            'confirmed' => 'bg-green-200 text-green-800',
            'cancelled' => 'bg-red-200 text-red-800',
            'active' => 'bg-green-200 text-green-800',
            'inactive' => 'bg-gray-200 text-gray-800',
            'open' => 'bg-green-200 text-green-800',
            'closed' => 'bg-red-200 text-red-800',
        ];

        $class = $colors[$status] ?? 'bg-gray-200 text-gray-800';
        return '<span class="px-2 py-1 rounded text-xs ' . $class . '">' . Str::ucfirst($status) . '</span>';
    }
}

if (!function_exists('generate_unique_slug')) {
    function generate_unique_slug(string $modelClass, string $column, string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = $baseSlug;
        $suffix = 2;

        while (true) {
            $query = $modelClass::query()->where($column, $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
            if (! $query->exists()) {
                return $slug;
            }
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }
    }
}
