<?php

namespace App\Traits;

trait HasSlug
{
    public function slugForLocale(string $locale): string
    {
        return $locale === 'fr' ? $this->slug_fr : $this->slug_en;
    }
}
